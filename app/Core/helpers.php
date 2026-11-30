<?php
declare(strict_types=1);

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Session;

// ---------- Konfigurācija ----------

function config(string $key, mixed $default = null): mixed
{
    static $cache = [];
    [$file, $rest] = array_pad(explode('.', $key, 2), 2, null);
    $cache[$file] ??= (is_file(BASE_PATH . "/config/$file.php") ? require BASE_PATH . "/config/$file.php" : []);
    $value = $cache[$file];
    if ($rest === null) {
        return $value;
    }
    foreach (explode('.', $rest) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

// ---------- Izvade ----------

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** http_build_query ar formats[]=a&formats[]=b (bez indeksiem) */
function build_query(array $q): string
{
    return preg_replace('/%5B\\d+%5D=/', '%5B%5D=', http_build_query($q)) ?? '';
}

function url(string $path = '/', array $query = []): string
{
    $path = '/' . ltrim($path, '/');
    $query = array_filter($query, fn ($v) => $v !== null && $v !== '' && $v !== []);
    return $path . ($query ? '?' . build_query($query) : '');
}

function absolute_url(string $path = '/'): string
{
    return config('app.url') . url($path);
}

function asset(string $path): string
{
    $path = '/assets/' . ltrim($path, '/');
    $file = BASE_PATH . '/public' . $path;
    return is_file($file) ? $path . '?v=' . substr((string) filemtime($file), -6) : $path;
}

/** Pašreizējais URL ar mainītiem query parametriem (null → izņem). */
function query_url(array $changes, ?string $path = null): string
{
    $q = array_merge(Request::current()->query(), $changes);
    unset($q['lapa']);
    $q = array_filter($q, fn ($v) => $v !== null && $v !== '' && $v !== []);
    return ($path ?? Request::current()->path) . ($q ? '?' . build_query($q) : '');
}

function icon(string $name, string $class = '', bool $fill = false): string
{
    return '<span class="icon ' . ($fill ? 'icon-fill ' : '') . e($class) . '" aria-hidden="true">' . e($name) . '</span>';
}

function is_active(string $prefix, bool $exact = false): bool
{
    $path = Request::current()->path;
    return $exact ? $path === $prefix : ($path === $prefix || str_starts_with($path, rtrim($prefix, '/') . '/'));
}

// ---------- Atbildes ----------

function redirect(string $to, int $status = 302): never
{
    header('Location: ' . $to, true, $status);
    exit;
}

function back(): never
{
    $ref = Request::current()->header('Referer');
    $host = parse_url(config('app.url'), PHP_URL_HOST);
    if ($ref && (parse_url($ref, PHP_URL_HOST) === $host || parse_url($ref, PHP_URL_HOST) === ($_SERVER['HTTP_HOST'] ?? ''))) {
        $path = parse_url($ref, PHP_URL_PATH) . (($q = parse_url($ref, PHP_URL_QUERY)) ? "?$q" : '');
        redirect($path);
    }
    redirect('/');
}

function json(mixed $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// ---------- Sesija, formas ----------

function flash(string $type, string $message): void
{
    Session::flash($type, $message);
}

function with_errors(array $errors, array $input = []): void
{
    unset($input['password'], $input['password_confirmation'], $input['_token']);
    $_SESSION['_errors_next'] = $errors;
    $_SESSION['_old_input_next'] = $input;
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old_input'][$key] ?? $default;
}

function error(string $key): ?string
{
    return $_SESSION['_errors'][$key] ?? null;
}

function errors(): array
{
    return $_SESSION['_errors'] ?? [];
}

function field_error(string $key): string
{
    $err = error($key);
    return $err ? '<p class="field-error">' . e($err) . '</p>' : '';
}

function csrf_token(): string
{
    return Csrf::token();
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}

function auth(): ?array
{
    return Auth::user();
}

// ---------- Formatēšana (latviski) ----------

/** 20 € / 21,50 € */
function money(mixed $amount, bool $withSymbol = true): string
{
    $a = (float) $amount;
    $s = fmod($a, 1.0) === 0.0 ? number_format($a, 0, ',', ' ') : number_format($a, 2, ',', ' ');
    return $withSymbol ? $s . ' €' : $s;
}

function rating(mixed $value): string
{
    return number_format((float) $value, 1, ',', '');
}

/** Latviešu daudzskaitlis: plural(5, 'skolotāju', 'skolotājs', 'skolotāji') */
function plural(int $n, string $zero, string $one, string $many, bool $withNumber = true): string
{
    $mod10 = $n % 10;
    $mod100 = $n % 100;
    $word = match (true) {
        $mod10 === 0 || ($mod100 >= 11 && $mod100 <= 19) => $zero,
        $mod10 === 1 && $mod100 !== 11 => $one,
        default => $many,
    };
    return $withNumber ? number_format($n, 0, ',', ' ') . ' ' . $word : $word;
}

const LV_MONTHS = ['', 'janvāris', 'februāris', 'marts', 'aprīlis', 'maijs', 'jūnijs', 'jūlijs', 'augusts', 'septembris', 'oktobris', 'novembris', 'decembris'];
const LV_MONTHS_GEN = ['', 'janvārī', 'februārī', 'martā', 'aprīlī', 'maijā', 'jūnijā', 'jūlijā', 'augustā', 'septembrī', 'oktobrī', 'novembrī', 'decembrī'];
const LV_MONTHS_SHORT = ['', 'janv.', 'febr.', 'marts', 'apr.', 'maijs', 'jūn.', 'jūl.', 'aug.', 'sept.', 'okt.', 'nov.', 'dec.'];
const LV_DAYS = [1 => 'pirmdiena', 'otrdiena', 'trešdiena', 'ceturtdiena', 'piektdiena', 'sestdiena', 'svētdiena'];
const LV_DAYS_SHORT = [1 => 'P', 'O', 'T', 'C', 'Pk', 'S', 'Sv'];
const LV_DAYS_ABBR = [1 => 'Pirmd.', 'Otrd.', 'Trešd.', 'Ceturtd.', 'Piektd.', 'Sestd.', 'Svētd.'];

function dt(mixed $value): DateTimeImmutable
{
    return $value instanceof DateTimeInterface ? DateTimeImmutable::createFromInterface($value) : new DateTimeImmutable((string) $value);
}

/** 12. marts / 12. marts, 14:00 */
function lv_date(mixed $value, bool $withTime = false, bool $withYear = false): string
{
    $d = dt($value);
    $s = $d->format('j') . '. ' . LV_MONTHS[(int) $d->format('n')];
    if ($withYear) {
        $s .= ' ' . $d->format('Y');
    }
    return $withTime ? $s . ', ' . $d->format('H:i') : $s;
}

function lv_weekday(mixed $value): string
{
    return LV_DAYS[(int) dt($value)->format('N')];
}

/** Šodien / Rīt / Vakar / 12. marts */
function lv_relative_day(mixed $value): string
{
    $d = dt($value)->setTime(0, 0);
    $today = new DateTimeImmutable('today');
    $diff = (int) $today->diff($d)->format('%r%a');
    return match ($diff) {
        0 => 'Šodien',
        1 => 'Rīt',
        -1 => 'Vakar',
        default => lv_date($d),
    };
}

/** pirms 2 st. / pirms 3 dienām */
function time_ago(mixed $value): string
{
    $sec = time() - dt($value)->getTimestamp();
    return match (true) {
        $sec < 60 => 'tikko',
        $sec < 3600 => 'pirms ' . intdiv($sec, 60) . ' min',
        $sec < 86400 => 'pirms ' . intdiv($sec, 3600) . ' st.',
        $sec < 86400 * 2 => 'vakar',
        $sec < 86400 * 30 => 'pirms ' . intdiv($sec, 86400) . ' ' . plural(intdiv($sec, 86400), 'dienām', 'dienas', 'dienām', false),
        $sec < 86400 * 365 => 'pirms ' . intdiv($sec, 86400 * 30) . ' mēn.',
        default => lv_date($value, false, true),
    };
}

function response_time(int $minutes): string
{
    return match (true) {
        $minutes <= 45 => '~30 min',
        $minutes <= 90 => '~1 st.',
        $minutes <= 240 => '~' . (int) round($minutes / 60) . ' st.',
        $minutes <= 1440 => 'dienas laikā',
        default => 'dažu dienu laikā',
    };
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name)) ?: [];
    $i = mb_substr($parts[0] ?? '', 0, 1);
    if (count($parts) > 1) {
        $i .= mb_substr(end($parts), 0, 1);
    }
    return mb_strtoupper($i);
}

/** Īsais vārds: "Laura B." */
function short_name(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name)) ?: [];
    return count($parts) > 1 ? $parts[0] . ' ' . mb_substr(end($parts), 0, 1) . '.' : $name;
}

function first_name(string $name): string
{
    return explode(' ', trim($name))[0];
}

function avatar_html(?string $src, string $name, string $class = 'w-10 h-10', string $text = 'text-sm'): string
{
    if ($src) {
        $url = str_starts_with($src, 'http') ? $src : $src;
        return '<img src="' . e($url) . '" alt="' . e($name) . '" class="' . e($class) . ' rounded-full object-cover bg-sand-100 shrink-0" loading="lazy">';
    }
    $palette = ['bg-ink-100 text-ink', 'bg-sage-soft text-sage-ink', 'bg-mustard-soft text-mustard-ink', 'bg-coral-soft text-coral-ink'];
    $color = $palette[crc32($name) % 4];
    return '<span class="' . e($class) . ' ' . $color . ' ' . e($text) . ' rounded-full inline-flex items-center justify-center font-semibold shrink-0" aria-hidden="true">' . e(initials($name)) . '</span>';
}

function str_limit(?string $text, int $limit): string
{
    $text = trim((string) $text);
    return mb_strlen($text) > $limit ? rtrim(mb_substr($text, 0, $limit - 1)) . '…' : $text;
}

function slugify(string $text): string
{
    $map = ['ā' => 'a', 'č' => 'c', 'ē' => 'e', 'ģ' => 'g', 'ī' => 'i', 'ķ' => 'k', 'ļ' => 'l', 'ņ' => 'n', 'š' => 's', 'ū' => 'u', 'ž' => 'z', 'ō' => 'o', 'ŗ' => 'r'];
    $text = strtr(mb_strtolower($text), $map);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-');
}

function paragraphs(?string $text): string
{
    $parts = preg_split("/\n\s*\n/", trim((string) $text)) ?: [];
    return implode('', array_map(fn ($p) => '<p>' . nl2br(e(trim($p))) . '</p>', array_filter($parts)));
}

/** Rīga → Rīgā, Daugavpils → Daugavpilī, Cēsis → Cēsīs, Ogre → Ogrē */
function lv_locative(string $city): string
{
    return match (true) {
        str_ends_with($city, 'is') && !str_ends_with($city, 'pils') => mb_substr($city, 0, -2) . 'īs',
        str_ends_with($city, 'pils') => mb_substr($city, 0, -1) . 'ī',
        str_ends_with($city, 'a') => mb_substr($city, 0, -1) . 'ā',
        str_ends_with($city, 'e') => mb_substr($city, 0, -1) . 'ē',
        default => $city,
    };
}

/** Matemātika → Matemātikas, Vēsture → Vēstures (priekšmeta ģenitīvs virsrakstiem) */
function lv_genitive(string $subject): string
{
    return match (true) {
        $subject === 'Sagatavošanās CE' => 'CE sagatavošanas',
        str_ends_with($subject, 'priekšmeti') => mb_substr($subject, 0, -1) . 'u',
        str_ends_with($subject, 'ls') => mb_substr($subject, 0, -1) . 'a',
        str_ends_with($subject, 'a') || str_ends_with($subject, 'e') => $subject . 's',
        default => $subject,
    };
}

function format_label(string $format): string
{
    return match ($format) {
        'online' => 'Tiešsaistē',
        'in_person' => 'Klātienē',
        'at_student' => 'Pie skolēna mājās',
        default => $format,
    };
}

function format_icon(string $format): string
{
    return match ($format) {
        'online' => 'videocam',
        'in_person' => 'location_on',
        'at_student' => 'home',
        default => 'school',
    };
}

const LANGUAGES = ['lv' => 'Latviešu', 'en' => 'Angļu', 'ru' => 'Krievu', 'de' => 'Vācu', 'fr' => 'Franču', 'es' => 'Spāņu'];

/** Video saite → iegulšanas URL (YouTube / Vimeo) */
function video_embed(?string $url): ?string
{
    if (!$url) {
        return null;
    }
    if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([\w-]{11})~', $url, $m)) {
        return 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?autoplay=1&rel=0';
    }
    if (preg_match('~vimeo\.com/(\d+)~', $url, $m)) {
        return 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1&dnt=1';
    }
    return null;
}
