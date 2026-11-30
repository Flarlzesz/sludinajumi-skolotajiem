<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\HttpException;
use App\Core\RateLimiter;
use App\Core\View;
use App\Models\Booking;
use App\Models\Conversation;
use App\Models\Tutor;

final class MessageController extends Controller
{
    /** Skolēns sāk sarunu no profila */
    public function start(string $slug): never
    {
        $tutor = Tutor::findBySlug($slug);
        $this->abortUnless($tutor && $tutor['status'] === 'active', 404);
        $data = $this->validate(['message' => 'required|min:5|max:2000']);
        $conv = Conversation::between((int) $tutor['id'], (int) Auth::id());
        Conversation::send($conv, (int) Auth::id(), $data['message']);
        flash('success', 'Ziņa nosūtīta!');
        redirect("/panelis/zinas/$conv");
    }

    public function index(): never
    {
        $u = $this->user();
        $filter = $this->request->str('filtrs') === 'neizlasitas' ? 'unread' : 'all';
        $list = Conversation::forUser((int) $u['id'], $filter);
        // Datorā uzreiz atveram jaunāko sarunu
        if ($list && $filter === 'all' && !$this->request->str('saraksts')) {
            $this->renderThread($list, (int) $list[0]['id'], true);
        }
        $this->view('messages/index', ['conversations' => $list, 'active' => null, 'filter' => $filter], 'dashboard');
    }

    public function show(string $id): never
    {
        $u = $this->user();
        $this->renderThread(Conversation::forUser((int) $u['id']), (int) $id);
    }

    private function renderThread(array $list, int $id, bool $listFirstOnMobile = false): never
    {
        $u = $this->user();
        $conv = Conversation::findFor($id, (int) $u['id']);
        $this->abortUnless((bool) $conv, 404);
        Conversation::markRead($id, (int) $u['id']);
        foreach ($list as &$c) {
            if ((int) $c['id'] === $id) {
                $c['unread'] = 0;
            }
        }

        $tutorId = (int) $conv['tutor_id'];
        $studentId = (int) $conv['student_id'];
        $next = array_values(array_filter(
            Booking::forUser((int) $u['id'], $u['role'] === 'tutor' ? 'tutor' : 'student', 'upcoming', 20),
            fn ($b) => (int) $b['tutor_id'] === $tutorId && (int) $b['student_id'] === $studentId
        ))[0] ?? null;

        $this->view('messages/index', [
            'conversations' => $list,
            'active' => $conv,
            'messages' => Conversation::messages($id),
            'nextLesson' => $next,
            'filter' => 'all',
            'listFirstOnMobile' => $listFirstOnMobile,
        ], 'dashboard');
    }

    public function send(string $id): never
    {
        $u = $this->user();
        $conv = Conversation::findFor((int) $id, (int) $u['id']);
        $this->abortUnless((bool) $conv, 404);
        $key = 'msg:' . $u['id'];
        if (RateLimiter::tooMany($key, 30, 60)) {
            throw new HttpException(429, 'Tu sūti ziņas pārāk ātri. Uzgaidi mirkli.');
        }
        $data = $this->validate(['body' => 'required|max:2000']);
        RateLimiter::hit($key, 60);
        $msg = Conversation::send((int) $id, (int) $u['id'], $data['body']);
        if ($this->request->isAjax()) {
            json(['html' => View::make('messages/_message', ['m' => $msg, 'me' => (int) $u['id']], 'none'), 'id' => (int) $msg['id']]);
        }
        redirect("/panelis/zinas/$id#beigas");
    }

    /** Jaunās ziņas kopš ?pec=ID */
    public function poll(string $id): never
    {
        $u = $this->user();
        $conv = Conversation::findFor((int) $id, (int) $u['id']);
        $this->abortUnless((bool) $conv, 404);
        $msgs = Conversation::messages((int) $id, (int) $this->request->int('pec', 0));
        Conversation::markRead((int) $id, (int) $u['id']);
        $html = '';
        foreach ($msgs as $m) {
            $html .= View::make('messages/_message', ['m' => $m, 'me' => (int) $u['id']], 'none');
        }
        json(['html' => $html, 'last' => $msgs ? (int) end($msgs)['id'] : null]);
    }

    public function unread(): never
    {
        json(['count' => Conversation::unreadCount((int) $this->user()['id'])]);
    }
}
