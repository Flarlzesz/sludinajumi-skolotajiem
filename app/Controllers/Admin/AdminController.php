<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database as DB;
use App\Models\Tutor;

final class AdminController extends Controller
{
    public function index(): never
    {
        $tab = in_array($this->request->str('cilne'), ['skolotaji', 'atsauksmes', 'zinojumi'], true) ? $this->request->str('cilne') : 'skolotaji';
        $q = $this->request->str('q');
        $data = [
            'tab' => $tab,
            'q' => $q,
            'stats' => DB::one("SELECT
                (SELECT count(*) FROM users WHERE role = 'student') AS students,
                (SELECT count(*) FROM tutor_profiles WHERE status = 'active') AS tutors,
                (SELECT count(*) FROM tutor_profiles WHERE status = 'draft') AS drafts,
                (SELECT count(*) FROM bookings WHERE created_at > now() - interval '30 days') AS bookings30,
                (SELECT count(*) FROM reports WHERE status = 'open') AS reports"),
        ];
        if ($tab === 'skolotaji') {
            $data['tutors'] = DB::all(
                "SELECT u.id, u.name, u.email, u.avatar, u.created_at, p.slug, p.status, p.is_verified, p.is_featured, p.avg_rating, p.reviews_count
                 FROM tutor_profiles p JOIN users u ON u.id = p.user_id
                 WHERE (:q = '' OR u.name ILIKE :like OR u.email ILIKE :like)
                 ORDER BY p.status = 'active' DESC, u.created_at DESC LIMIT 100",
                ['q' => $q, 'like' => "%$q%"]
            );
        } elseif ($tab === 'atsauksmes') {
            $data['reviews'] = DB::all(
                "SELECT r.*, s.name AS student_name, t.name AS tutor_name FROM reviews r
                 JOIN users s ON s.id = r.student_id JOIN users t ON t.id = r.tutor_id
                 ORDER BY r.is_hidden DESC, r.rating ASC, r.created_at DESC LIMIT 100"
            );
        } else {
            $data['reports'] = DB::all(
                "SELECT rp.*, t.name AS tutor_name, p.slug, u.name AS reporter_name FROM reports rp
                 JOIN users t ON t.id = rp.tutor_id LEFT JOIN tutor_profiles p ON p.user_id = rp.tutor_id
                 LEFT JOIN users u ON u.id = rp.reporter_id ORDER BY rp.status, rp.created_at DESC LIMIT 100"
            );
        }
        $this->view('admin/index', $data, 'dashboard');
    }

    public function toggleTutor(string $id, string $field): never
    {
        $col = match ($field) {
            'parbaudits' => 'is_verified',
            'izcelts' => 'is_featured',
            default => null,
        };
        if ($field === 'statuss') {
            DB::query("UPDATE tutor_profiles SET status = CASE WHEN status = 'active' THEN 'paused' ELSE 'active' END WHERE user_id = ? AND status <> 'draft'", [(int) $id]);
        } elseif ($col) {
            DB::query("UPDATE tutor_profiles SET $col = NOT $col WHERE user_id = ?", [(int) $id]);
        }
        flash('success', 'Saglabāts.');
        back();
    }

    public function toggleReview(string $id): never
    {
        $tutorId = DB::value('UPDATE reviews SET is_hidden = NOT is_hidden WHERE id = ? RETURNING tutor_id', [(int) $id]);
        if ($tutorId) {
            Tutor::recalcRating((int) $tutorId);
        }
        flash('success', 'Atsauksmes redzamība mainīta.');
        back();
    }

    public function resolveReport(string $id): never
    {
        DB::query("UPDATE reports SET status = 'resolved' WHERE id = ?", [(int) $id]);
        flash('success', 'Ziņojums atzīmēts kā atrisināts.');
        back();
    }
}
