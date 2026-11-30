<?php
declare(strict_types=1);

namespace App\Controllers\Dashboard;

use App\Core\Controller;
use App\Core\Database as DB;
use App\Models\Booking;
use App\Models\Review;
use App\Models\Tutor;

final class ReviewController extends Controller
{
    public function index(): never
    {
        $u = $this->user();
        $profile = Tutor::profileForUser((int) $u['id']);
        $this->view('dashboard/reviews', [
            'reviews' => Review::forTutor((int) $u['id'], 100),
            'distribution' => Review::distribution((int) $u['id']),
            'profile' => $profile,
            't' => $u,
        ], 'dashboard');
    }

    public function reply(string $id): never
    {
        $u = $this->user();
        $r = Review::find((int) $id);
        $this->abortUnless($r && (int) $r['tutor_id'] === (int) $u['id'], 404);
        $data = $this->validate(['reply' => 'required|min:2|max:1000']);
        DB::query('UPDATE reviews SET tutor_reply = ?, replied_at = now() WHERE id = ?', [$data['reply'], (int) $id]);
        flash('success', 'Atbilde publicēta.');
        back();
    }

    /** Skolēns novērtē pagājušu nodarbību */
    public function store(string $bookingId): never
    {
        $u = $this->user();
        $b = Booking::find((int) $bookingId);
        $this->abortUnless($b && (int) $b['student_id'] === (int) $u['id'] && $b['status'] === 'confirmed' && $b['is_past'] && !$b['review_id'], 403, 'Šo nodarbību nevar novērtēt.');
        $data = $this->validate(['rating' => 'required|integer|between:1,5', 'body' => 'required|min:10|max:1500']);
        DB::insert('reviews', [
            'booking_id' => (int) $bookingId, 'tutor_id' => $b['tutor_id'], 'student_id' => $u['id'],
            'subject_label' => $b['subject'], 'rating' => (int) $data['rating'], 'body' => $data['body'],
        ]);
        Tutor::recalcRating((int) $b['tutor_id']);
        flash('success', 'Paldies par atsauksmi!');
        redirect('/panelis/rezervacijas');
    }
}
