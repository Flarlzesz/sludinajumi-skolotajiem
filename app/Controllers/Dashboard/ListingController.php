<?php
declare(strict_types=1);

namespace App\Controllers\Dashboard;

use App\Core\Controller;
use App\Core\Database as DB;
use App\Models\Tutor;

final class ListingController extends Controller
{
    public function index(): never
    {
        $u = $this->user();
        $this->view('dashboard/listings', [
            'profile' => Tutor::profileForUser((int) $u['id']),
            'listings' => Tutor::listings((int) $u['id'], false),
        ], 'dashboard');
    }

    public function toggle(string $id): never
    {
        $u = $this->user();
        DB::query("UPDATE listings SET status = CASE WHEN status = 'active' THEN 'paused' ELSE 'active' END WHERE id = ? AND tutor_id = ?", [(int) $id, (int) $u['id']]);
        flash('success', 'Sludinājuma statuss mainīts.');
        back();
    }

    public function toggleProfile(): never
    {
        $u = $this->user();
        $p = Tutor::profileForUser((int) $u['id']);
        if ($p['status'] === 'draft') {
            redirect('/panelis/sludinajums');
        }
        $new = $p['status'] === 'active' ? 'paused' : 'active';
        DB::query('UPDATE tutor_profiles SET status = ?, updated_at = now() WHERE user_id = ?', [$new, (int) $u['id']]);
        flash('success', $new === 'active' ? 'Profils atkal redzams meklēšanā.' : 'Profils paslēpts no meklēšanas.');
        back();
    }
}
