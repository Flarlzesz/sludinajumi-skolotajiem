<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database as DB;
use App\Core\HttpException;
use App\Core\Paginator;
use App\Models\Conversation;
use App\Models\StudentRequest;
use App\Models\Taxonomy;

final class StudentRequestController extends Controller
{
    public function index(): never
    {
        $r = $this->request;
        $subject = $r->str('prieksmets') ? Taxonomy::subject($r->str('prieksmets')) : null;
        $level = $r->str('limenis') ? Taxonomy::level($r->str('limenis')) : null;
        $city = $r->str('pilseta') ? Taxonomy::city($r->str('pilseta')) : null;
        $page = max(1, $r->int('lapa', 1));
        $filters = [
            'subject_id' => $subject['id'] ?? null,
            'level_id' => $level['id'] ?? null,
            'city_id' => $city['id'] ?? null,
            'format' => array_key_exists($r->str('formats'), StudentRequest::FORMATS) ? $r->str('formats') : null,
            'budget' => $r->int('budzets'),
        ];
        $res = StudentRequest::search($filters + ['limit' => 12, 'offset' => ($page - 1) * 12]);
        $this->view('requests/index', [
            'items' => $res['items'],
            'total' => $res['total'],
            'paginator' => new Paginator($res['total'], 12, $page),
            'stats' => StudentRequest::stats(),
            'offered' => Auth::is('tutor') ? StudentRequest::offeredIds((int) Auth::id()) : [],
            'subjects' => Taxonomy::subjects(),
            'levels' => Taxonomy::levels(),
            'cities' => Taxonomy::cities(),
            'sel' => ['prieksmets' => $subject['slug'] ?? '', 'limenis' => $level['slug'] ?? '', 'pilseta' => $city['slug'] ?? '', 'formats' => $filters['format'] ?? '', 'budzets' => $filters['budget'] ?? ''],
        ]);
    }

    public function show(string $id): never
    {
        $req = StudentRequest::find((int) $id);
        if (!$req) {
            throw new HttpException(404, 'Pieprasījums nav atrasts.');
        }
        $isOwner = Auth::id() === (int) $req['student_id'];
        $this->view('requests/show', [
            'req' => $req,
            'isOwner' => $isOwner,
            'offers' => $isOwner ? StudentRequest::offers((int) $id) : [],
            'hasOffered' => Auth::is('tutor') && StudentRequest::hasOffered((int) $id, (int) Auth::id()),
        ]);
    }

    public function create(): never
    {
        $this->view('requests/create', [
            'subjects' => Taxonomy::subjects(),
            'levels' => Taxonomy::levels(),
            'cities' => Taxonomy::cities(),
        ]);
    }

    public function store(): never
    {
        $data = $this->validate([
            'subject_id' => 'required|integer|exists:subjects,id',
            'level_id' => 'nullable|integer|exists:levels,id',
            'city_id' => 'nullable|integer|exists:cities,id',
            'title' => 'required|min:10|max:120',
            'body' => 'required|min:20|max:2000',
            'format' => 'required|in:any,online,in_person,at_student',
            'frequency' => 'nullable|max:40',
            'preferred_time' => 'nullable|max:60',
            'budget_max' => 'nullable|numeric|min:5|max:200',
        ]);
        $id = DB::insert('student_requests', $data + ['student_id' => Auth::id()]);
        flash('success', 'Pieprasījums publicēts! Skolotāji tev rakstīs ziņās.');
        redirect("/pieprasijumi/$id");
    }

    /** Skolotājs piedāvā nodarbības → piedāvājums + saruna */
    public function offer(string $id): never
    {
        $req = StudentRequest::find((int) $id);
        $this->abortUnless($req && $req['status'] === 'open', 404);
        $tutorId = (int) Auth::id();
        if (StudentRequest::hasOffered((int) $id, $tutorId)) {
            flash('info', 'Tu jau esi atsaucies uz šo pieprasījumu.');
            back();
        }
        $hasProfile = DB::value("SELECT status FROM tutor_profiles WHERE user_id = ?", [$tutorId]);
        if ($hasProfile !== 'active') {
            flash('info', 'Lai piedāvātu nodarbības, vispirms publicē savu sludinājumu.');
            redirect('/panelis/sludinajums');
        }
        $data = $this->validate(['message' => 'required|min:20|max:1500']);
        DB::transaction(function () use ($id, $tutorId, $req, $data) {
            DB::insert('request_offers', ['request_id' => (int) $id, 'tutor_id' => $tutorId, 'message' => $data['message']]);
            $conv = Conversation::between($tutorId, (int) $req['student_id']);
            Conversation::send($conv, null, '📌 Atbilde uz pieprasījumu: „' . $req['title'] . '”', 'system');
            Conversation::send($conv, $tutorId, $data['message']);
        });
        flash('success', 'Piedāvājums nosūtīts! Saruna ir pieejama sadaļā Ziņas.');
        redirect("/pieprasijumi/$id");
    }

    public function close(string $id): never
    {
        $req = StudentRequest::find((int) $id);
        $this->abortUnless($req && (int) $req['student_id'] === Auth::id(), 404);
        DB::query("UPDATE student_requests SET status = CASE WHEN status = 'open' THEN 'closed' ELSE 'open' END WHERE id = ?", [(int) $id]);
        flash('success', $req['status'] === 'open' ? 'Pieprasījums slēgts.' : 'Pieprasījums atkal atvērts.');
        back();
    }
}
