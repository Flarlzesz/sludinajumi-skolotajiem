<?php
declare(strict_types=1);

namespace App\Controllers\Dashboard;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database as DB;
use App\Core\Uploader;
use App\Models\Taxonomy;

final class SettingsController extends Controller
{
    public function index(): never
    {
        $this->view('dashboard/settings', ['u' => $this->user(), 'cities' => Taxonomy::cities()], 'dashboard');
    }

    public function update(): never
    {
        $u = $this->user();
        $data = $this->validate([
            'name' => 'required|min:3|max:80',
            'phone' => 'nullable|max:30',
            'city_id' => 'nullable|integer|exists:cities,id',
        ]);
        $update = $data;
        if ($file = $this->request->file('avatar')) {
            try {
                $update['avatar'] = Uploader::image($file, 'avatars/' . $u['id']);
            } catch (\Throwable $e) {
                with_errors(['avatar' => $e->getMessage()], $data);
                back();
            }
        }
        DB::update('users', $update, 'id = :uid', ['uid' => $u['id']]);
        flash('success', 'Iestatījumi saglabāti.');
        back();
    }

    public function password(): never
    {
        $u = $this->user();
        $data = $this->validate(['current_password' => 'required', 'password' => 'required|min:8|max:200|confirmed']);
        $hash = DB::value('SELECT password_hash FROM users WHERE id = ?', [$u['id']]);
        if (!password_verify((string) $data['current_password'], (string) $hash)) {
            with_errors(['current_password' => 'Pašreizējā parole nav pareiza.']);
            back();
        }
        DB::query('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash((string) $data['password'], PASSWORD_DEFAULT), $u['id']]);
        flash('success', 'Parole nomainīta.');
        back();
    }

    public function destroy(): never
    {
        $u = $this->user();
        $hash = DB::value('SELECT password_hash FROM users WHERE id = ?', [$u['id']]);
        if (!password_verify((string) $this->request->input('password'), (string) $hash)) {
            with_errors(['delete_password' => 'Nepareiza parole.']);
            back();
        }
        DB::query('DELETE FROM users WHERE id = ?', [$u['id']]);
        Auth::logout();
        flash('info', 'Tavs konts un visi dati ir dzēsti.');
        redirect('/');
    }
}
