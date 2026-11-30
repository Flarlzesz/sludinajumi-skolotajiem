<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\HttpException;
use App\Core\View;
use App\Models\Booking;
use App\Models\Favorite;
use App\Models\Review;
use App\Models\Tutor;

final class TutorController extends Controller
{
    private function load(string $slug): array
    {
        $tutor = Tutor::findBySlug($slug);
        $isOwner = $tutor && Auth::id() === (int) $tutor['id'];
        if (!$tutor || ($tutor['status'] !== 'active' && !$isOwner && !Auth::is('admin'))) {
            throw new HttpException(404, 'Šis skolotāja profils nav atrasts vai vairs nav aktīvs.');
        }
        return $tutor;
    }

    public function show(string $slug): never
    {
        $tutor = $this->load($slug);
        $id = (int) $tutor['id'];
        $isOwner = Auth::id() === $id;
        if (!$isOwner) {
            Tutor::trackView($id);
        }

        $listings = Tutor::listings($id);
        $formats = array_keys(array_filter([
            'online' => $tutor['teaches_online'],
            'in_person' => $tutor['teaches_in_person'],
            'at_student' => $tutor['teaches_at_student'],
        ]));

        $this->view('tutor/show', [
            't' => $tutor,
            'isOwner' => $isOwner,
            'listings' => $listings,
            'education' => Tutor::education($id),
            'reviews' => Review::forTutor($id, 3),
            'distribution' => Review::distribution($id),
            'slots' => Booking::freeSlots($id, 60),
            'formats' => $formats,
            'similar' => Tutor::similar($tutor, 3),
            'favIds' => Favorite::ids(Auth::id()),
        ]);
    }

    /** "Rādīt vairāk atsauksmes" (HTML fragments) */
    public function reviews(string $slug): never
    {
        $tutor = $this->load($slug);
        $offset = max(0, (int) $this->request->int('no', 3));
        $items = Review::forTutor((int) $tutor['id'], 6, $offset);
        $html = '';
        foreach ($items as $r) {
            $html .= View::make('partials/review', ['r' => $r, 't' => $tutor], 'none');
        }
        json(['html' => $html, 'next' => count($items) === 6 ? $offset + 6 : null]);
    }

    /** Brīvie laiki rezervācijas kartītei */
    public function slots(string $slug): never
    {
        $tutor = $this->load($slug);
        $duration = in_array($this->request->int('ilgums'), [30, 45, 60, 90], true) ? $this->request->int('ilgums') : 60;
        $slots = Booking::freeSlots((int) $tutor['id'], $duration);
        $days = [];
        foreach ($slots as $date => $times) {
            $days[] = [
                'date' => $date,
                'label' => lv_relative_day($date),
                'weekday' => LV_DAYS_ABBR[(int) date('N', strtotime($date))],
                'day' => date('j', strtotime($date)) . '. ' . LV_MONTHS_SHORT[(int) date('n', strtotime($date))],
                'times' => $times,
            ];
        }
        json(['days' => $days]);
    }
}
