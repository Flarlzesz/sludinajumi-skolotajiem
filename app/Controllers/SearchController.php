<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\HttpException;
use App\Core\Paginator;
use App\Core\View;
use App\Models\Favorite;
use App\Models\Taxonomy;
use App\Models\Tutor;

final class SearchController extends Controller
{
    private const FORMAT_MAP = ['tiessaiste' => 'online', 'klatiene' => 'in_person', 'majas' => 'at_student'];

    public function index(?string $subjectSlug = null, ?string $citySlug = null): never
    {
        $r = $this->request;

        // Priekšmets: no URL ceļa vai ?prieksmets=
        $subjectInput = $subjectSlug ?? $r->str('prieksmets');
        $subject = $subjectInput !== '' ? Taxonomy::subject($subjectInput) : null;
        if ($subjectSlug !== null && !$subject) {
            throw new HttpException(404, 'Šāds priekšmets netika atrasts.');
        }
        $freeText = ($subjectInput !== '' && !$subject) ? $subjectInput : $r->str('q');

        // Vieta: pilsēta vai "Tiešsaistē"
        $placeInput = $citySlug ?? $r->str('vieta');
        $online = in_array(slugify($placeInput), ['tiessaiste', 'tiessaistes', 'online'], true);
        $city = (!$online && $placeInput !== '') ? Taxonomy::city($placeInput) : null;
        if ($citySlug !== null && !$city && !$online) {
            throw new HttpException(404, 'Šāda pilsēta netika atrasta.');
        }

        $level = $r->str('limenis') !== '' ? Taxonomy::level($r->str('limenis')) : null;
        $formats = array_values(array_filter(array_map(fn ($f) => self::FORMAT_MAP[$f] ?? null, $r->arr('formats'))));
        $priceMin = $r->int('cena_no');
        $priceMax = $r->int('cena_lidz');
        $sort = array_key_exists($r->str('kartot'), Tutor::SORTS) ? $r->str('kartot') : 'atbilstosakie';
        $mapView = $r->str('skats') === 'karte';

        // Glīts URL: /skolotaji/matematika/riga?...
        $pretty = $this->prettyUrl($subject, $city, $online);
        if (!$r->isAjax() && $subjectSlug === null && $subject) {
            redirect($pretty);
        }

        $filters = [
            'subject_id' => $subject['id'] ?? null,
            'level_id' => $level['id'] ?? null,
            'city_id' => $city['id'] ?? null,
            'online_only' => $online,
            'formats' => $formats,
            'price_min' => $priceMin && $priceMin > 5 ? $priceMin : null,
            'price_max' => $priceMax && $priceMax < 60 ? $priceMax : null,
            'rating' => in_array($r->str('vertejums'), ['4', '4.5'], true) ? (float) $r->str('vertejums') : null,
            'languages' => array_values(array_intersect($r->arr('valoda'), array_keys(LANGUAGES))),
            'days' => array_values(array_filter(array_map('intval', $r->arr('dienas')), fn ($d) => $d >= 1 && $d <= 7)),
            'times' => array_values(array_intersect($r->arr('laiks'), array_keys(Tutor::TIME_BLOCKS))),
            'verified' => $r->bool('parbauditi'),
            'trial' => $r->bool('izmeginajums'),
            'q' => $freeText !== '' ? mb_substr($freeText, 0, 60) : null,
            'sort' => $sort,
        ];

        $perPage = $mapView ? 100 : (int) config('app.per_page');
        $page = max(1, $r->int('lapa', 1));
        $result = Tutor::search($filters + ['limit' => $perPage, 'offset' => ($page - 1) * $perPage]);
        $paginator = new Paginator($result['total'], $perPage, $page);

        $title = $this->title($subject, $city, $online, $level);
        $active = $this->activeChips($r, $level, $formats, $filters);

        $data = [
            'tutors' => $result['items'],
            'total' => $result['total'],
            'paginator' => $paginator,
            'title' => $title,
            'subject' => $subject,
            'city' => $city,
            'online' => $online,
            'level' => $level,
            'filters' => $filters,
            'active' => $active,
            'sort' => $sort,
            'mapView' => $mapView,
            'favIds' => Favorite::ids(auth()['id'] ?? null),
            'values' => [
                'prieksmets' => $subject['name'] ?? $freeText,
                'limenis' => $level['slug'] ?? '',
                'vieta' => $online ? 'Tiešsaistē' : ($city['name'] ?? ''),
            ],
            'subjects' => Taxonomy::subjects(),
            'levels' => Taxonomy::levels(),
            'cities' => Taxonomy::cities(),
            'pretty' => $pretty,
        ];

        if ($r->isAjax()) {
            $view = new View('search/_results', $data);
            $view->layout = 'none';
            json([
                'html' => $view->render(),
                'chips' => View::make('search/_chips', $data, 'none'),
                'total' => $result['total'],
                'title' => $title,
                'url' => $pretty,
                'markers' => $mapView ? $this->markers($result['items']) : null,
            ]);
        }

        $data['markers'] = $mapView ? $this->markers($result['items']) : [];
        $this->view('search/index', $data);
    }

    public function subjects(): never
    {
        $all = Taxonomy::subjectsWithCounts();
        $grouped = [];
        foreach ($all as $s) {
            $grouped[$s['category']][] = $s;
        }
        $this->view('search/subjects', ['grouped' => $grouped, 'cities' => Taxonomy::cities()]);
    }

    private function prettyUrl(?array $subject, ?array $city, bool $online): string
    {
        $path = '/skolotaji';
        $q = $this->request->query();
        unset($q['prieksmets'], $q['vieta'], $q['lapa']);
        if ($subject) {
            $path .= '/' . $subject['slug'];
            if ($city) {
                $path .= '/' . $city['slug'];
            } elseif ($online) {
                $path .= '/tiessaiste';
            }
        } elseif ($city) {
            $q['vieta'] = $city['slug'];
        } elseif ($online) {
            $q['vieta'] = 'tiessaiste';
        }
        if (($q['kartot'] ?? '') === 'atbilstosakie') {
            unset($q['kartot']);
        }
        $q = array_filter($q, fn ($v) => $v !== '' && $v !== [] && $v !== null);
        return $path . ($q ? '?' . build_query($q) : '');
    }

    private function title(?array $subject, ?array $city, bool $online, ?array $level): string
    {
        $who = $subject ? lv_genitive($subject['name']) . ' skolotāji' : 'Privātskolotāji';
        $where = $city ? ' ' . lv_locative($city['name']) : ($online ? ' tiešsaistē' : '');
        return $who . $where;
    }

    private function activeChips($r, ?array $level, array $formats, array $f): array
    {
        $chips = [];
        if ($level) {
            $chips[] = [$level['name'], query_url(['limenis' => null])];
        }
        foreach ($r->arr('formats') as $fm) {
            if (isset(self::FORMAT_MAP[$fm])) {
                $rest = array_values(array_diff($r->arr('formats'), [$fm]));
                $chips[] = [format_label(self::FORMAT_MAP[$fm]), query_url(['formats' => $rest ?: null])];
            }
        }
        if ($f['price_min'] || $f['price_max']) {
            $chips[] = [($f['price_min'] ?: 5) . '–' . ($f['price_max'] ?: '60+') . ' €', query_url(['cena_no' => null, 'cena_lidz' => null])];
        }
        if ($f['rating']) {
            $chips[] = [rating($f['rating']) . '+ ★', query_url(['vertejums' => null])];
        }
        foreach ($f['languages'] as $l) {
            $chips[] = [LANGUAGES[$l], query_url(['valoda' => array_values(array_diff($f['languages'], [$l])) ?: null])];
        }
        if ($f['days']) {
            $chips[] = [implode(', ', array_map(fn ($d) => LV_DAYS_SHORT[$d], $f['days'])), query_url(['dienas' => null])];
        }
        foreach ($f['times'] as $t) {
            $chips[] = [Tutor::TIME_BLOCKS[$t][0], query_url(['laiks' => array_values(array_diff($f['times'], [$t])) ?: null])];
        }
        if ($f['verified']) {
            $chips[] = ['Pārbaudīti', query_url(['parbauditi' => null])];
        }
        if ($f['trial']) {
            $chips[] = ['Izmēģinājuma nodarbība', query_url(['izmeginajums' => null])];
        }
        if ($f['q']) {
            $chips[] = ['„' . $f['q'] . '”', query_url(['q' => null])];
        }
        return $chips;
    }

    private function markers(array $tutors): array
    {
        return array_values(array_filter(array_map(function ($t) {
            if ($t['lat'] === null) {
                return null;
            }
            // Neliela, bet stabila nobīde, lai skolotāji vienā pilsētā nepārklātos (precīza adrese netiek rādīta)
            $h = crc32((string) $t['id']);
            return [
                'lat' => (float) $t['lat'] + (($h % 200) - 100) / 4000,
                'lng' => (float) $t['lng'] + ((intdiv($h, 200) % 200) - 100) / 2500,
                'price' => money($t['min_price']),
                'name' => $t['name'],
                'subjects' => implode(' · ', array_slice(array_column($t['subjects'], 'name'), 0, 2)),
                'rating' => $t['reviews_count'] ? rating($t['avg_rating']) : null,
                'url' => '/skolotajs/' . $t['slug'],
                'avatar' => $t['avatar'],
            ];
        }, $tutors)));
    }
}
