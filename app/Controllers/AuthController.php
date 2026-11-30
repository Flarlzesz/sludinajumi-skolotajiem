<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database as DB;
use App\Core\Mailer;
use App\Core\RateLimiter;
use App\Core\Session;
use App\Models\Tutor;

final class AuthController extends Controller
{
    public function loginForm(): never
    {
        $this->view('auth/login', [], 'auth');
    }

    public function login(): never
    {
        $email = mb_strtolower($this->request->str('email'));
        $key = 'login:' . $this->request->ip() . ':' . $email;
        if (RateLimiter::tooMany($key, 5, 900)) {
            with_errors(['email' => 'Pārāk daudz neveiksmīgu mēģinājumu. Mēģini vēlreiz pēc 15 minūtēm.'], ['email' => $email]);
            back();
        }
        $this->validate(['email' => 'required|email', 'password' => 'required']);
        $user = Auth::attempt($email, (string) $this->request->input('password'));
        if (!$user) {
            RateLimiter::hit($key, 900);
            with_errors(['email' => 'Nepareizs e-pasts vai parole.'], ['email' => $email]);
            back();
        }
        RateLimiter::clear($key);
        Auth::login($user);
        flash('success', 'Sveiks atpakaļ, ' . first_name($user['name']) . '!');
        $intended = Session::pull('intended');
        redirect($intended && str_starts_with($intended, '/') && !str_starts_with($intended, '//') ? $intended : '/panelis');
    }

    public function registerForm(): never
    {
        $role = $this->request->str('loma') === 'skolotajs' ? 'tutor' : 'student';
        $this->view('auth/register', ['role' => $role], 'auth');
    }

    public function register(): never
    {
        $key = 'register:' . $this->request->ip();
        if (RateLimiter::tooMany($key, 10, 3600)) {
            with_errors(['email' => 'Pārāk daudz reģistrāciju no šīs adreses. Mēģini vēlāk.'], $this->request->all());
            back();
        }
        $data = $this->validate([
            'role' => 'required|in:student,tutor',
            'name' => 'required|min:3|max:80',
            'email' => 'required|email|max:160|unique:users,email',
            'password' => 'required|min:8|max:200',
            'terms' => 'accepted',
        ]);
        RateLimiter::hit($key, 3600);

        $id = DB::transaction(function () use ($data) {
            $id = (int) DB::insert('users', [
                'role' => $data['role'],
                'name' => $data['name'],
                'email' => mb_strtolower($data['email']),
                'password_hash' => password_hash((string) $data['password'], PASSWORD_DEFAULT),
            ]);
            if ($data['role'] === 'tutor') {
                DB::insert('tutor_profiles', ['user_id' => $id, 'slug' => Tutor::uniqueSlug($data['name'], $id)], 'user_id');
            }
            return $id;
        });

        Auth::login(['id' => $id]);
        if ($data['role'] === 'tutor') {
            flash('success', 'Konts izveidots! Tagad izveidosim tavu sludinājumu — tas aizņems ~5 minūtes.');
            redirect('/panelis/sludinajums/1');
        }
        flash('success', 'Laipni lūgts Mācītavā, ' . first_name($data['name']) . '!');
        $intended = Session::pull('intended');
        redirect($intended && str_starts_with($intended, '/') && !str_starts_with($intended, '//') ? $intended : '/skolotaji');
    }

    public function logout(): never
    {
        Auth::logout();
        flash('info', 'Tu esi izgājis no konta.');
        redirect('/');
    }

    public function forgotForm(): never
    {
        $this->view('auth/forgot', [], 'auth');
    }

    public function forgot(): never
    {
        $data = $this->validate(['email' => 'required|email']);
        $key = 'forgot:' . $this->request->ip();
        if (!RateLimiter::tooMany($key, 5, 3600)) {
            RateLimiter::hit($key, 3600);
            $user = DB::one('SELECT id, name, email FROM users WHERE lower(email) = lower(?)', [$data['email']]);
            if ($user) {
                $token = bin2hex(random_bytes(32));
                DB::query('DELETE FROM password_resets WHERE lower(email) = lower(?)', [$user['email']]);
                DB::query("INSERT INTO password_resets (email, token_hash, expires_at) VALUES (?, ?, now() + interval '1 hour')", [$user['email'], hash('sha256', $token)]);
                $link = config('app.url') . '/atjaunot-paroli/' . $token . '?e=' . rawurlencode($user['email']);
                Mailer::send($user['email'], 'Paroles atjaunošana — Mācītava', "Sveiki, {$user['name']}!\n\nLai iestatītu jaunu paroli, atver šo saiti (derīga 1 stundu):\n$link\n\nJa paroli nemainīji, vienkārši ignorē šo vēstuli.\n\nMācītava");
            }
        }
        // Vienāda atbilde neatkarīgi no tā, vai konts eksistē
        flash('success', 'Ja šāds konts eksistē, nosūtījām saiti paroles atjaunošanai uz e-pastu.');
        redirect('/ienakt');
    }

    public function resetForm(string $token): never
    {
        $this->view('auth/reset', ['token' => $token, 'email' => $this->request->str('e')], 'auth');
    }

    public function reset(string $token): never
    {
        $data = $this->validate(['email' => 'required|email', 'password' => 'required|min:8|max:200|confirmed']);
        $row = DB::one('SELECT * FROM password_resets WHERE lower(email) = lower(?) AND expires_at > now()', [$data['email']]);
        if (!$row || !hash_equals($row['token_hash'], hash('sha256', $token))) {
            with_errors(['email' => 'Saite ir nederīga vai beigusies. Pieprasi jaunu.'], ['email' => $data['email']]);
            back();
        }
        DB::query('UPDATE users SET password_hash = ? WHERE lower(email) = lower(?)', [password_hash((string) $data['password'], PASSWORD_DEFAULT), $data['email']]);
        DB::query('DELETE FROM password_resets WHERE lower(email) = lower(?)', [$data['email']]);
        flash('success', 'Parole nomainīta. Tagad vari ienākt.');
        redirect('/ienakt');
    }
}
