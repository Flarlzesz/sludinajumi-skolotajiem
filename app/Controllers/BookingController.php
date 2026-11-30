<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database as DB;
use App\Core\HttpException;
use App\Models\Booking;
use App\Models\Conversation;
use App\Models\Tutor;

final class BookingController extends Controller
{
    /** Skolēns rezervē laiku skolotāja profilā */
    public function store(string $slug): never
    {
        $tutor = Tutor::findBySlug($slug);
        if (!$tutor || $tutor['status'] !== 'active') {
            throw new HttpException(404);
        }
        $r = $this->request;
        $duration = (int) $r->int('duration', 60);
        $slot = $r->str('slot');
        $format = $r->str('format', 'online');
        $listingId = (int) $r->int('listing_id');

        $fail = function (string $msg, bool $reload = false) use ($r) {
            if ($r->isAjax()) {
                json(['error' => $msg, 'reload' => $reload], 422);
            }
            flash('error', $msg);
            back();
        };

        if (!in_array($duration, [30, 45, 60, 90], true) || ($duration === 30 && !$tutor['offers_trial'])) {
            $fail('Nederīgs nodarbības ilgums.');
        }
        $allowed = array_keys(array_filter(['online' => $tutor['teaches_online'], 'in_person' => $tutor['teaches_in_person'], 'at_student' => $tutor['teaches_at_student']]));
        if (!in_array($format, $allowed, true)) {
            $fail('Šis skolotājs nepiedāvā izvēlēto nodarbības veidu.');
        }
        $listing = DB::one("SELECT * FROM listings WHERE id = ? AND tutor_id = ? AND status = 'active'", [$listingId, $tutor['id']]);
        if (!$listing) {
            $fail('Izvēlies priekšmetu.');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $slot) || !Booking::isSlotFree((int) $tutor['id'], $slot, $duration)) {
            $fail('Šis laiks diemžēl vairs nav brīvs. Izvēlies citu.', true);
        }

        $price = match ($duration) { 30 => 0, 45 => $listing['price_45'] ?? $listing['price_60'] * 0.8, 90 => $listing['price_90'] ?? $listing['price_60'] * 1.5, default => $listing['price_60'] };
        $note = mb_substr($r->str('note'), 0, 500);
        $studentId = (int) Auth::id();

        $id = DB::transaction(function () use ($tutor, $studentId, $listing, $slot, $duration, $format, $price, $note) {
            $id = Booking::create([
                'tutor_id' => $tutor['id'], 'student_id' => $studentId, 'listing_id' => $listing['id'],
                'starts_at' => $slot, 'duration_min' => $duration, 'format' => $format,
                'is_trial' => $duration === 30 ? 't' : 'f', 'price' => round((float) $price, 2), 'note' => $note ?: null,
            ]);
            $conv = Conversation::between((int) $tutor['id'], $studentId);
            Conversation::send($conv, null, sprintf('📅 Rezervācijas pieprasījums: %s, %s, %d min (%s).', lv_relative_day($slot), date('H:i', strtotime($slot)), $duration, format_label($format)), 'system');
            if ($note) {
                Conversation::send($conv, $studentId, $note);
            }
            return $id;
        });

        flash('success', 'Rezervācijas pieprasījums nosūtīts! Skolotājs to apstiprinās tuvākajā laikā.');
        $to = '/panelis/rezervacijas?jauna=' . $id;
        $r->isAjax() ? json(['redirect' => $to]) : redirect($to);
    }

    public function index(): never
    {
        $u = $this->user();
        $role = $u['role'] === 'tutor' ? 'tutor' : 'student';
        $this->view('dashboard/bookings', [
            'role' => $role,
            'pending' => Booking::forUser((int) $u['id'], $role, 'pending'),
            'upcoming' => Booking::forUser((int) $u['id'], $role, 'upcoming'),
            'past' => Booking::forUser((int) $u['id'], $role, 'past', 30),
        ], 'dashboard');
    }

    /** apstiprinat | noraidit | atcelt */
    public function update(string $id, string $action): never
    {
        $u = $this->user();
        $b = Booking::find((int) $id);
        $isTutor = $b && (int) $b['tutor_id'] === (int) $u['id'];
        $isStudent = $b && (int) $b['student_id'] === (int) $u['id'];
        $this->abortUnless($isTutor || $isStudent, 404);

        $new = match (true) {
            $action === 'apstiprinat' && $isTutor && $b['status'] === 'pending' => 'confirmed',
            $action === 'noraidit' && $isTutor && $b['status'] === 'pending' => 'declined',
            $action === 'atcelt' && in_array($b['status'], ['pending', 'confirmed'], true) && !$b['is_past'] => 'cancelled',
            default => null,
        };
        if (!$new) {
            flash('error', 'Šo darbību nevar veikt.');
            back();
        }
        Booking::setStatus((int) $id, $new);
        if ($new === 'confirmed') {
            DB::query('UPDATE tutor_profiles SET lessons_count = lessons_count + 1 WHERE user_id = ?', [$b['tutor_id']]);
        }
        $labels = ['confirmed' => 'apstiprināja', 'declined' => 'noraidīja', 'cancelled' => 'atcēla'];
        $conv = Conversation::between((int) $b['tutor_id'], (int) $b['student_id']);
        Conversation::send($conv, null, sprintf('%s %s nodarbību %s, %s.', first_name($u['name']), $labels[$new], lv_relative_day($b['starts_at']), date('H:i', strtotime($b['starts_at']))), 'system');

        flash('success', match ($new) {
            'confirmed' => 'Nodarbība apstiprināta.',
            'declined' => 'Pieprasījums noraidīts.',
            default => 'Nodarbība atcelta.',
        });
        back();
    }

    public function ics(string $id): never
    {
        $u = $this->user();
        $b = Booking::find((int) $id);
        $this->abortUnless($b && in_array((int) $u['id'], [(int) $b['tutor_id'], (int) $b['student_id']], true), 404);
        header('Content-Type: text/calendar; charset=utf-8');
        header('Content-Disposition: attachment; filename="nodarbiba-' . (int) $id . '.ics"');
        echo Booking::ics($b);
        exit;
    }
}
