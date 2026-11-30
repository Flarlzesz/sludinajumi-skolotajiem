<?php
declare(strict_types=1);

namespace App\Controllers\Dashboard;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database as DB;
use App\Core\HttpException;
use App\Core\Uploader;
use App\Models\Taxonomy;
use App\Models\Tutor;

final class ListingWizardController extends Controller
{
    public const STEPS = [1 => 'Pamatinformācija', 2 => 'Priekšmeti un līmeņi', 3 => 'Cenas un formāts', 4 => 'Pieejamība', 5 => 'Foto un apraksts'];
    public const BLOCKS = [8, 10, 12, 14, 16, 18, 20]; // 2 h bloki: 08–10 … 20–22

    private function uid(): int
    {
        return (int) Auth::id();
    }

    private function profile(): array
    {
        $p = Tutor::profileForUser($this->uid());
        if (!$p) {
            DB::insert('tutor_profiles', ['user_id' => $this->uid(), 'slug' => Tutor::uniqueSlug(Auth::user()['name'], $this->uid())], 'user_id');
            $p = Tutor::profileForUser($this->uid());
        }
        return $p;
    }

    public function start(): never
    {
        $p = $this->profile();
        redirect('/panelis/sludinajums/' . ($p['status'] === 'draft' ? max(1, min(5, (int) $p['wizard_step'])) : 1));
    }

    public function show(string $step): never
    {
        $step = (int) $step;
        if (!isset(self::STEPS[$step])) {
            throw new HttpException(404);
        }
        $this->view("wizard/step$step", $this->data($step), 'wizard');
    }

    private function data(int $step): array
    {
        $p = $this->profile();
        $listings = Tutor::listings($this->uid(), false);
        $availability = Tutor::availability($this->uid());
        $education = Tutor::education($this->uid());
        $user = Auth::user();
        $grid = [];
        foreach ($availability as $a) {
            foreach (self::BLOCKS as $h) {
                if ((int) substr($a['start_time'], 0, 2) <= $h && (int) substr($a['end_time'], 0, 2) >= $h + 2) {
                    $grid[(int) $a['weekday']][$h] = true;
                }
            }
        }
        return [
            'step' => $step,
            'p' => $p,
            'user' => $user,
            'listings' => $listings,
            'grid' => $grid,
            'education' => $education,
            'subjects' => Taxonomy::subjects(),
            'levels' => Taxonomy::levels(),
            'cities' => Taxonomy::cities(),
            'completeness' => Tutor::completeness($p + ['avatar' => $user['avatar']], $listings, count($availability), count($education)),
        ];
    }

    public function save(string $step): never
    {
        $step = (int) $step;
        if (!isset(self::STEPS[$step])) {
            throw new HttpException(404);
        }
        $action = $this->request->str('action', 'next');
        $draft = $action === 'draft';

        // 2. solis: priekšmetu pievienošana / noņemšana (strādā arī bez JS)
        if ($step === 2 && $action === 'add') {
            $this->addSubject();
            redirect('/panelis/sludinajums/2');
        }
        if ($step === 2 && str_starts_with($action, 'remove:')) {
            DB::query('DELETE FROM listings WHERE id = ? AND tutor_id = ?', [(int) substr($action, 7), $this->uid()]);
            redirect('/panelis/sludinajums/2');
        }

        $errors = $this->persist($step, !$draft && $action !== 'back');

        if ($draft) {
            DB::query('UPDATE tutor_profiles SET updated_at = now() WHERE user_id = ?', [$this->uid()]);
            json(['ok' => true, 'saved_at' => date('H:i'), 'errors' => $errors]);
        }
        if ($action === 'back') {
            redirect('/panelis/sludinajums/' . max(1, $step - 1));
        }
        if ($errors) {
            with_errors($errors, $this->request->all());
            redirect("/panelis/sludinajums/$step");
        }

        $p = $this->profile();
        if ($step < 5) {
            DB::query('UPDATE tutor_profiles SET wizard_step = GREATEST(wizard_step, ?), updated_at = now() WHERE user_id = ?', [$step + 1, $this->uid()]);
            redirect('/panelis/sludinajums/' . ($step + 1));
        }

        // Publicēšana
        $wasDraft = $p['status'] === 'draft';
        DB::query("UPDATE tutor_profiles SET status = CASE WHEN status = 'draft' THEN 'active' ELSE status END, wizard_step = 6, updated_at = now() WHERE user_id = ?", [$this->uid()]);
        flash('success', $wasDraft ? '🎉 Sludinājums publicēts! Tagad skolēni var tevi atrast.' : 'Izmaiņas saglabātas.');
        redirect($wasDraft ? '/skolotajs/' . $p['slug'] : '/panelis');
    }

    private function addSubject(): void
    {
        $sid = (int) $this->request->int('subject_id');
        if (!Taxonomy::subjectById($sid)) {
            flash('error', 'Izvēlies priekšmetu no saraksta.');
            return;
        }
        $count = (int) DB::value('SELECT count(*) FROM listings WHERE tutor_id = ?', [$this->uid()]);
        if ($count >= 6) {
            flash('error', 'Var pievienot ne vairāk kā 6 priekšmetus.');
            return;
        }
        $base = DB::value('SELECT price_60 FROM listings WHERE tutor_id = ? ORDER BY sort LIMIT 1', [$this->uid()]) ?? 20;
        DB::query(
            'INSERT INTO listings (tutor_id, subject_id, price_45, price_60, price_90, sort) VALUES (?, ?, ?, ?, ?, ?) ON CONFLICT (tutor_id, subject_id) DO NOTHING',
            [$this->uid(), $sid, round($base * 0.8), $base, round($base * 1.42), $count]
        );
    }

    /** Saglabā soļa datus. $strict = true → atgriež kļūdas, ja trūkst obligāto lauku. */
    private function persist(int $step, bool $strict): array
    {
        $r = $this->request;
        $uid = $this->uid();
        $errors = [];

        switch ($step) {
            case 1:
                $name = $r->str('name');
                $headline = $r->str('headline');
                if (mb_strlen($name) >= 3 && mb_strlen($name) <= 80) {
                    DB::query('UPDATE users SET name = ? WHERE id = ?', [$name, $uid]);
                } else {
                    $errors['name'] = 'Ievadi vārdu un uzvārdu.';
                }
                $cityId = $r->int('city_id');
                if ($cityId && Taxonomy::cityById($cityId)) {
                    DB::query('UPDATE users SET city_id = ? WHERE id = ?', [$cityId, $uid]);
                } elseif ($strict) {
                    $errors['city_id'] = 'Izvēlies pilsētu.';
                }
                if ($file = $r->file('avatar')) {
                    try {
                        DB::query('UPDATE users SET avatar = ? WHERE id = ?', [Uploader::image($file, "avatars/$uid"), $uid]);
                    } catch (\Throwable $e) {
                        $errors['avatar'] = $e->getMessage();
                    }
                }
                if (mb_strlen($headline) > 0 && mb_strlen($headline) < 20 && $strict) {
                    $errors['headline'] = 'Virsrakstam jābūt vismaz 20 rakstzīmēm.';
                }
                $langs = array_values(array_intersect($r->arr('languages'), array_keys(LANGUAGES)));
                DB::update('tutor_profiles', [
                    'headline' => mb_substr($headline, 0, 120) ?: null,
                    'area_label' => mb_substr($r->str('area_label'), 0, 60) ?: null,
                    'languages' => DB::pgArray($langs ?: ['lv']),
                    'experience_years' => $r->int('experience_years') !== null ? max(0, min(60, (int) $r->int('experience_years'))) : null,
                ], 'user_id = :uid', ['uid' => $uid]);
                if ($strict && mb_strlen($headline) === 0) {
                    $errors['headline'] = 'Uzraksti īsu virsrakstu.';
                }
                break;

            case 2:
                $listings = Tutor::listings($uid, false);
                $levels = $r->arr('levels');
                foreach ($listings as $l) {
                    DB::query('DELETE FROM listing_levels WHERE listing_id = ?', [$l['id']]);
                    $ids = array_values(array_filter(array_map('intval', (array) ($levels[$l['id']] ?? []))));
                    foreach ($ids as $lv) {
                        DB::query('INSERT INTO listing_levels (listing_id, level_id) VALUES (?, ?) ON CONFLICT DO NOTHING', [$l['id'], $lv]);
                    }
                    if ($strict && !$ids) {
                        $errors['levels'] = 'Katram priekšmetam atzīmē vismaz vienu līmeni.';
                    }
                }
                if ($strict && !$listings) {
                    $errors['subjects'] = 'Pievieno vismaz vienu priekšmetu.';
                }
                break;

            case 3:
                $formats = [
                    'teaches_online' => $r->bool('teaches_online'),
                    'teaches_in_person' => $r->bool('teaches_in_person'),
                    'teaches_at_student' => $r->bool('teaches_at_student'),
                ];
                if ($strict && !array_filter($formats)) {
                    $errors['formats'] = 'Izvēlies vismaz vienu nodarbību veidu.';
                }
                DB::update('tutor_profiles', array_map(fn ($v) => $v ? 't' : 'f', $formats) + [
                    'address' => mb_substr($r->str('address'), 0, 160) ?: null,
                    'travel_radius_km' => $formats['teaches_at_student'] ? max(1, min(50, (int) $r->int('travel_radius_km', 10))) : null,
                    'offers_trial' => $r->bool('offers_trial') ? 't' : 'f',
                    'package_discount' => max(0, min(50, (int) $r->int('package_discount', 0))),
                ], 'user_id = :uid', ['uid' => $uid]);
                $prices = $r->arr('prices');
                foreach (Tutor::listings($uid, false) as $l) {
                    $row = (array) ($prices[$l['id']] ?? []);
                    $p = fn ($k) => is_numeric($row[$k] ?? null) && $row[$k] >= 3 && $row[$k] <= 300 ? round((float) $row[$k], 2) : null;
                    if ($p(60) === null) {
                        if ($strict) {
                            $errors['prices'] = 'Norādi 60 minūšu cenu katram priekšmetam (3–300 €).';
                        }
                        continue;
                    }
                    DB::query('UPDATE listings SET price_45 = ?, price_60 = ?, price_90 = ? WHERE id = ? AND tutor_id = ?', [$p(45), $p(60), $p(90), $l['id'], $uid]);
                }
                break;

            case 4:
                $slots = $r->arr('slots');
                DB::query('DELETE FROM availability WHERE tutor_id = ?', [$uid]);
                $count = 0;
                for ($d = 1; $d <= 7; $d++) {
                    $hours = array_values(array_intersect(array_map('intval', (array) ($slots[$d] ?? [])), self::BLOCKS));
                    sort($hours);
                    // Apvieno blakus esošos blokus vienā logā
                    $start = null;
                    $prev = null;
                    foreach (array_merge($hours, [null]) as $h) {
                        if ($start !== null && ($h === null || $h !== $prev + 2)) {
                            DB::insert('availability', ['tutor_id' => $uid, 'weekday' => $d, 'start_time' => sprintf('%02d:00', $start), 'end_time' => sprintf('%02d:00', $prev + 2)]);
                            $count++;
                            $start = null;
                        }
                        if ($h !== null && $start === null) {
                            $start = $h;
                        }
                        $prev = $h;
                    }
                }
                if ($strict && !$count) {
                    $errors['slots'] = 'Atzīmē vismaz vienu laiku, kad esi pieejams.';
                }
                break;

            case 5:
                $bio = $r->str('bio');
                $video = $r->str('video_url');
                if ($video !== '' && !video_embed($video)) {
                    $errors['video_url'] = 'Ievadi YouTube vai Vimeo saiti.';
                    $video = '';
                }
                DB::update('tutor_profiles', ['bio' => mb_substr($bio, 0, 3000) ?: null, 'video_url' => $video ?: null], 'user_id = :uid', ['uid' => $uid]);
                if ($strict && mb_strlen($bio) < 100) {
                    $errors['bio'] = 'Pastāsti par sevi vismaz 100 rakstzīmēs (tagad ' . mb_strlen($bio) . ').';
                }
                DB::query('DELETE FROM education WHERE tutor_id = ?', [$uid]);
                foreach (array_slice($r->arr('edu'), 0, 5) as $i => $e) {
                    $title = trim((string) ($e['title'] ?? ''));
                    $inst = trim((string) ($e['institution'] ?? ''));
                    if ($title === '' || $inst === '') {
                        continue;
                    }
                    $y = fn ($v) => is_numeric($v) && $v >= 1950 && $v <= 2100 ? (int) $v : null;
                    DB::insert('education', ['tutor_id' => $uid, 'title' => mb_substr($title, 0, 120), 'institution' => mb_substr($inst, 0, 120), 'year_from' => $y($e['from'] ?? null), 'year_to' => $y($e['to'] ?? null), 'sort' => $i]);
                }
                if ($strict && !Auth::user()['avatar'] && !DB::value('SELECT avatar FROM users WHERE id = ?', [$uid])) {
                    $errors['avatar'] = 'Pievieno profila foto (1. solī).';
                }
                break;
        }
        return $errors;
    }
}
