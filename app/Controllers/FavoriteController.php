<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database as DB;
use App\Models\Favorite;

final class FavoriteController extends Controller
{
    public function toggle(string $id): never
    {
        $u = $this->user();
        $this->abortUnless($u['role'] !== 'tutor', 403, 'Izlase pieejama skolēnu un vecāku kontiem.');
        $this->abortUnless((bool) DB::value("SELECT 1 FROM tutor_profiles WHERE user_id = ? AND status = 'active'", [(int) $id]), 404);
        $active = Favorite::toggle((int) $u['id'], (int) $id);
        if ($this->request->isAjax()) {
            json(['active' => $active]);
        }
        flash('success', $active ? 'Saglabāts izlasē' : 'Izņemts no izlases');
        back();
    }
}
