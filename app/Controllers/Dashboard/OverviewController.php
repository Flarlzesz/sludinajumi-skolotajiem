<?php
declare(strict_types=1);

namespace App\Controllers\Dashboard;

use App\Core\Controller;
use App\Core\Database as DB;
use App\Models\Booking;
use App\Models\Conversation;
use App\Models\Favorite;
use App\Models\StudentRequest;
use App\Models\Tutor;

final class OverviewController extends Controller
{
    public function index(): never
    {
        $u = $this->user();
        $id = (int) $u['id'];

        if ($u['role'] === 'admin') {
            redirect('/admin');
        }

        if ($u['role'] === 'tutor') {
            $profile = Tutor::profileForUser($id);
            $listings = Tutor::listings($id, false);
            $series = Tutor::viewsSeries($id, 30);
            $views30 = array_sum(array_column($series, 'count'));
            $viewsPrev = (int) DB::value("SELECT COALESCE(sum(count), 0) FROM profile_views WHERE tutor_id = ? AND day BETWEEN CURRENT_DATE - 59 AND CURRENT_DATE - 30", [$id]);
            $this->view('dashboard/overview-tutor', [
                'u' => $u,
                'profile' => $profile,
                'listings' => $listings,
                'series' => $series,
                'views30' => $views30,
                'viewsChange' => $viewsPrev ? round(($views30 - $viewsPrev) / $viewsPrev * 100) : null,
                'pending' => Booking::forUser($id, 'tutor', 'pending', 5),
                'upcoming' => Booking::forUser($id, 'tutor', 'upcoming', 5),
                'upcomingCount' => (int) DB::value("SELECT count(*) FROM bookings WHERE tutor_id = ? AND status = 'confirmed' AND starts_at > now()", [$id]),
                'pendingCount' => (int) DB::value("SELECT count(*) FROM bookings WHERE tutor_id = ? AND status = 'pending' AND starts_at > now()", [$id]),
                'matching' => StudentRequest::matchingForTutor($id, 3),
                'completeness' => Tutor::completeness($profile + ['avatar' => $u['avatar']], $listings, count(Tutor::availability($id)), count(Tutor::education($id))),
            ], 'dashboard');
        }

        $this->view('dashboard/overview-student', [
            'u' => $u,
            'upcoming' => Booking::forUser($id, 'student', 'upcoming', 5),
            'pending' => Booking::forUser($id, 'student', 'pending', 5),
            'toReview' => Booking::awaitingReview($id),
            'favorites' => array_slice(Favorite::tutors($id), 0, 3),
            'requests' => StudentRequest::forStudent($id),
            'conversations' => array_slice(Conversation::forUser($id), 0, 3),
        ], 'dashboard');
    }

    public function favorites(): never
    {
        $u = $this->user();
        $this->view('dashboard/favorites', ['tutors' => Favorite::tutors((int) $u['id'])], 'dashboard');
    }

    public function requests(): never
    {
        $u = $this->user();
        if ($u['role'] === 'tutor') {
            $this->view('dashboard/requests-tutor', [
                'matching' => StudentRequest::matchingForTutor((int) $u['id'], 12),
                'offered' => DB::all(
                    "SELECT r.id, r.title, r.status, s.name AS subject, o.created_at AS offered_at
                     FROM request_offers o JOIN student_requests r ON r.id = o.request_id JOIN subjects s ON s.id = r.subject_id
                     WHERE o.tutor_id = ? ORDER BY o.created_at DESC LIMIT 20",
                    [$u['id']]
                ),
            ], 'dashboard');
        }
        $this->view('dashboard/requests-student', ['requests' => StudentRequest::forStudent((int) $u['id'])], 'dashboard');
    }
}
