<?php
declare(strict_types=1);

/**
 * Aizpilda datubāzi ar demo datiem.
 *   php bin/seed.php           — tikai ja datubāze ir tukša
 *   php bin/seed.php --force   — izdzēš visus datus un aizpilda no jauna (tikai lokāli!)
 *
 * Demo konti (parole: SEED_PASSWORD vai "demo1234" lokāli):
 *   skolotajs@macitava.lv (Laura Bērziņa), skolens@macitava.lv (Roberts Kalējs)
 * Administrators: ADMIN_EMAIL + ADMIN_PASSWORD (produkcijā obligāti), lokāli admin@macitava.lv
 */

require dirname(__DIR__) . '/app/bootstrap.php';
restore_exception_handler();

use App\Core\Database as DB;
use App\Core\Env;

$force = in_array('--force', $argv, true);
$isProd = config('app.env') === 'production';

if ((int) DB::value('SELECT count(*) FROM users') > 0) {
    if (!$force) {
        echo "Datubāzē jau ir dati — seed izlaists.\n";
        exit(0);
    }
    if ($isProd) {
        fwrite(STDERR, "--force nav atļauts produkcijā.\n");
        exit(1);
    }
    DB::pdo()->exec('TRUNCATE users, cities, subjects, levels, sessions, rate_limits, password_resets RESTART IDENTITY CASCADE');
}

mt_srand(20261129);
$d = require BASE_PATH . '/database/seeds/data.php';

$demoPass = (string) Env::get('SEED_PASSWORD', $isProd ? bin2hex(random_bytes(8)) : 'demo1234');
$demoHash = password_hash($demoPass, PASSWORD_DEFAULT);
$randomHash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);

DB::transaction(function () use ($d, $demoHash, $randomHash, $isProd) {
    // ---- Pilsētas, priekšmeti, līmeņi ----
    $city = [];
    foreach ($d['cities'] as $i => [$name, $slug, $lat, $lng]) {
        $city[$slug] = (int) DB::insert('cities', ['name' => $name, 'slug' => $slug, 'lat' => $lat, 'lng' => $lng, 'sort' => $i]);
    }
    $subject = [];
    $subjectName = [];
    foreach ($d['subjects'] as $i => [$name, $slug, $icon, $color, $cat, $popular]) {
        $subject[$slug] = (int) DB::insert('subjects', ['name' => $name, 'slug' => $slug, 'icon' => $icon, 'color' => $color, 'category' => $cat, 'is_popular' => $popular ? 't' : 'f', 'sort' => $i]);
        $subjectName[$slug] = $name;
    }
    $level = [];
    foreach ($d['levels'] as $i => [$name, $slug]) {
        $level[$slug] = (int) DB::insert('levels', ['name' => $name, 'slug' => $slug, 'sort' => $i]);
    }

    // ---- Skolēni ----
    $students = [];
    foreach ($d['students'] as $i => [$name, $photo]) {
        $email = $i === 0 ? 'skolens@macitava.lv' : slugify($name) . '@piemers.lv';
        $students[] = (int) DB::insert('users', [
            'role' => 'student', 'name' => $name, 'email' => $email,
            'password_hash' => $i === 0 ? $demoHash : $randomHash,
            'avatar' => $photo ? "/assets/img/students/$photo.webp" : null,
            'city_id' => $city['riga'],
            'created_at' => date('c', strtotime('-' . mt_rand(30, 400) . ' days')),
        ]);
    }

    // ---- Administrators ----
    $adminEmail = Env::get('ADMIN_EMAIL', $isProd ? null : 'admin@macitava.lv');
    $adminPass = Env::get('ADMIN_PASSWORD', $isProd ? null : 'demo1234');
    if ($adminEmail && $adminPass) {
        DB::insert('users', ['role' => 'admin', 'name' => 'Mācītavas administrators', 'email' => $adminEmail, 'password_hash' => password_hash((string) $adminPass, PASSWORD_DEFAULT)]);
    }

    // ---- Skolotāji ----
    $tutorIds = [];
    $tutorListings = [];
    foreach ($d['tutors'] as $i => $t) {
        $email = $i === 0 ? 'skolotajs@macitava.lv' : slugify($t['name']) . '@piemers.lv';
        $created = date('c', strtotime('-' . mt_rand(60, 900) . ' days'));
        $uid = (int) DB::insert('users', [
            'role' => 'tutor', 'name' => $t['name'], 'email' => $email,
            'password_hash' => $i === 0 ? $demoHash : $randomHash,
            'avatar' => $t['photo'] ? "/assets/img/tutors/{$t['photo']}.webp" : null,
            'city_id' => $city[$t['city']], 'created_at' => $created,
        ]);
        $tutorIds[$i] = $uid;
        DB::insert('tutor_profiles', [
            'user_id' => $uid,
            'slug' => slugify($t['name']) . '-' . $uid,
            'headline' => $t['headline'], 'bio' => $t['bio'],
            'languages' => DB::pgArray($t['languages']),
            'teaches_online' => str_contains($t['formats'], 'o') ? 't' : 'f',
            'teaches_in_person' => str_contains($t['formats'], 'i') ? 't' : 'f',
            'teaches_at_student' => str_contains($t['formats'], 's') ? 't' : 'f',
            'area_label' => $t['area'],
            'travel_radius_km' => str_contains($t['formats'], 's') ? 10 : null,
            'offers_trial' => $t['trial'] ? 't' : 'f',
            'package_discount' => $t['discount'],
            'experience_years' => $t['exp'],
            'is_verified' => $t['verified'] ? 't' : 'f',
            'is_featured' => $t['featured'] ? 't' : 'f',
            'status' => 'active', 'wizard_step' => 6,
            'lessons_count' => $t['lessons'], 'response_minutes' => $t['resp'],
            'created_at' => $created,
        ], 'user_id');

        $sort = 0;
        foreach ($t['subjects'] as $slug => [$p60, $lvls]) {
            $lid = (int) DB::insert('listings', [
                'tutor_id' => $uid, 'subject_id' => $subject[$slug],
                'price_45' => round($p60 * 0.8), 'price_60' => $p60, 'price_90' => round($p60 * 1.42),
                'status' => 'active', 'sort' => $sort++, 'views_count' => mt_rand(80, 900),
            ]);
            foreach ($lvls as $l) {
                DB::insert('listing_levels', ['listing_id' => $lid, 'level_id' => $level[$l]], '');
            }
            $tutorListings[$uid][] = ['id' => $lid, 'subject' => $subjectName[$slug], 'price' => $p60];
        }
        foreach ($t['education'] as $k => [$title, $inst, $from, $to]) {
            DB::insert('education', ['tutor_id' => $uid, 'title' => $title, 'institution' => $inst, 'year_from' => $from, 'year_to' => $to, 'sort' => $k]);
        }
        foreach ($t['avail'] as [$days, $from, $to]) {
            foreach ($days as $day) {
                DB::insert('availability', ['tutor_id' => $uid, 'weekday' => $day, 'start_time' => $from, 'end_time' => $to]);
            }
        }

        // Atsauksmes
        for ($r = 0; $r < $t['reviews']; $r++) {
            $rating = mt_rand(1, 100) <= 85 ? 5 : 4;
            $texts = $d['review_texts'][$rating];
            $listing = $tutorListings[$uid][array_rand($tutorListings[$uid])];
            $daysAgo = (int) (($r + 1) * (400 / max(1, $t['reviews'])) + mt_rand(0, 6));
            DB::insert('reviews', [
                'tutor_id' => $uid,
                'student_id' => $students[mt_rand(1, count($students) - 1)],
                'subject_label' => $listing['subject'],
                'rating' => $rating,
                'body' => str_replace('{name}', first_name($t['name']), $texts[mt_rand(0, count($texts) - 1)]),
                'tutor_reply' => mt_rand(1, 100) <= 30 ? $d['replies'][mt_rand(0, 2)] : null,
                'replied_at' => null,
                'created_at' => date('c', strtotime("-$daysAgo days")),
            ]);
        }

        // Profila skatījumi 60 dienām (ar augošu tendenci)
        $base = $t['featured'] ? 30 : 8;
        for ($day = 59; $day >= 0; $day--) {
            $trend = 1 + (60 - $day) / 60;
            DB::insert('profile_views', [
                'tutor_id' => $uid, 'day' => date('Y-m-d', strtotime("-$day days")),
                'count' => (int) round($base * $trend * (0.6 + mt_rand(0, 80) / 100)),
            ], '');
        }
    }

    DB::query("UPDATE reviews SET replied_at = created_at + interval '1 day' WHERE tutor_reply IS NOT NULL");
    DB::query('UPDATE tutor_profiles p SET avg_rating = s.avg, reviews_count = s.cnt
               FROM (SELECT tutor_id, round(avg(rating)::numeric, 1) AS avg, count(*) AS cnt FROM reviews WHERE NOT is_hidden GROUP BY tutor_id) s
               WHERE p.user_id = s.tutor_id');

    // ---- Lauras demo: rezervācijas, sarunas, izlase ----
    $laura = $tutorIds[0];
    $lauraMath = $tutorListings[$laura][0]['id'];
    [$roberts, $marta, $gustavs, $anna, $janis] = array_slice($students, 0, 5);

    $today = date('Y-m-d');
    $tomorrow = date('Y-m-d', strtotime('+1 day'));
    $bookings = [
        [$roberts, "$today 14:00", 60, 'online', 'confirmed', 'Logaritmiskie vienādojumi — gatavojamies ieskaitei.'],
        [$marta, "$today 16:30", 60, 'in_person', 'confirmed', 'Lineārie vienādojumi'],
        [$anna, "$tomorrow 10:00", 90, 'online', 'confirmed', 'Atkārtojums pirms CE'],
        [$gustavs, date('Y-m-d', strtotime('+2 days')) . ' 17:00', 60, 'online', 'pending', 'Labdien! Vēlos uzlabot fizikas atzīmes mehānikā un optikā. Vai Jums ir brīva vieta trešdienu pēcpusdienās?'],
        [$janis, date('Y-m-d', strtotime('+3 days')) . ' 15:00', 30, 'online', 'pending', 'Gribētu izmēģināt bezmaksas iepazīšanās nodarbību.'],
        [$roberts, date('Y-m-d', strtotime('-6 days')) . ' 14:00', 60, 'online', 'confirmed', 'Trigonometrija'],
        [$roberts, date('Y-m-d', strtotime('-13 days')) . ' 14:00', 60, 'online', 'confirmed', 'Kvadrātvienādojumi'],
    ];
    foreach ($bookings as [$sid, $at, $dur, $fmt, $status, $note]) {
        DB::insert('bookings', [
            'tutor_id' => $laura, 'student_id' => $sid, 'listing_id' => $lauraMath, 'starts_at' => $at,
            'duration_min' => $dur, 'format' => $fmt, 'is_trial' => $dur === 30 ? 't' : 'f',
            'price' => $dur === 30 ? 0 : ($dur === 90 ? 28 : 20), 'status' => $status, 'note' => $note,
            'created_at' => date('c', strtotime('-' . mt_rand(1, 5) . ' days')),
        ]);
    }

    $convos = [
        [$roberts, [
            [$roberts, 'Labdien, Laura! Vai mēs rītdienas nodarbībā varētu pievērsties logaritmiskajiem vienādojumiem? Man skolā piektdien ir ieskaite.', 130],
            [$laura, 'Sveiks, Robert! Protams, tas ir ļoti labs plāns. Es sagatavošu 3 tipiskākos uzdevumu tipus no iepriekšējo gadu centralizētajiem eksāmeniem.', 125],
            [$laura, 'Apskati šo formulu lapu un mēģini atrisināt 1. lapaspuses 3. uzdevumu.', 122],
            [$roberts, 'Lieliski, paldies! Es apskatīšu uzdevumus pirms mūsu nodarbības.', 98],
        ]],
        [$marta, [
            [$marta, 'Labdien! Vai mēs varētu pārcelt piektdienas nodarbību uz 17:00?', 300],
            [$laura, 'Sveika, Marta! Jā, 17:00 man der. Tiekamies!', 280],
            [$marta, 'Paldies! Vai mēs varētu pārcelt piektdienas nodarbību arī nākamnedēļ?', 200],
        ]],
        [$janis, [
            [$janis, 'Failu atvēru, viss skaidrs par trigonometriju. Paldies!', 1500],
        ]],
        [$anna, [
            [$laura, 'Sveika, Anna! Kā tev veicās eksāmenā?', 4400],
            [$anna, 'Eksāmena rezultāti ir klāt, ieguvu 89%! Liels paldies par palīdzību!', 4300],
        ]],
    ];
    foreach ($convos as [$sid, $msgs]) {
        $cid = (int) DB::insert('conversations', ['tutor_id' => $laura, 'student_id' => $sid]);
        $last = null;
        foreach ($msgs as $k => [$sender, $body, $minAgo]) {
            $last = date('c', strtotime("-$minAgo minutes"));
            DB::insert('messages', [
                'conversation_id' => $cid, 'sender_id' => $sender, 'body' => $body, 'created_at' => $last,
                'read_at' => ($sender === $laura || $k < count($msgs) - 1 || $sid === $janis || $sid === $anna) ? $last : null,
            ]);
        }
        DB::query('UPDATE conversations SET last_message_at = ? WHERE id = ?', [$last, $cid]);
    }

    foreach ([$laura, $tutorIds[1], $tutorIds[12]] as $fav) {
        DB::insert('favorites', ['user_id' => $roberts, 'tutor_id' => $fav], '');
    }

    // ---- Skolēnu pieprasījumi + piedāvājumi ----
    foreach ($d['requests'] as [$si, $subj, $lvl, $cty, $title, $body, $fmt, $freq, $time, $budget, $tag, $hoursAgo]) {
        $rid = (int) DB::insert('student_requests', [
            'student_id' => $students[$si], 'subject_id' => $subject[$subj], 'level_id' => $level[$lvl],
            'city_id' => $cty ? $city[$cty] : null, 'title' => $title, 'body' => $body, 'format' => $fmt,
            'frequency' => $freq, 'preferred_time' => $time, 'budget_max' => $budget, 'tag' => $tag,
            'created_at' => date('c', strtotime("-$hoursAgo hours")),
        ]);
        $offers = mt_rand(1, 5);
        $pool = array_slice($tutorIds, 1);
        shuffle($pool);
        foreach (array_slice($pool, 0, $offers) as $tid) {
            DB::insert('request_offers', ['request_id' => $rid, 'tutor_id' => $tid, 'message' => 'Labdien! Labprāt palīdzētu — man ir pieredze tieši ar šādām tēmām. Uzrakstiet, kad jums būtu ērti sākt.'], '');
        }
    }
});

echo "Demo dati ielādēti.\n";
echo "  Skolotājs: skolotajs@macitava.lv\n  Skolēns:   skolens@macitava.lv\n";
echo $isProd && !Env::get('SEED_PASSWORD') ? "  (paroles nejaušas — iestati SEED_PASSWORD, ja vajag demo pieeju)\n" : "  Parole:    $demoPass\n";
