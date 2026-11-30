<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Attēlu augšupielāde: validē, pārkodē ar GD (noņem EXIF un iespējamu kaitīgu saturu),
 * samazina un saglabā kā WebP. Produkcijā → Supabase Storage, lokāli → public/uploads.
 */
final class Uploader
{
    private const MAX_BYTES = 5 * 1024 * 1024;
    private const TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    /** @return string publiskais URL vai ceļš (/uploads/...) */
    public static function image(array $file, string $folder, int $maxSize = 800): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new \InvalidArgumentException('Neizdevās augšupielādēt failu. Mēģini vēlreiz.');
        }
        if ($file['size'] > self::MAX_BYTES) {
            throw new \InvalidArgumentException('Attēls ir par lielu (maks. 5 MB).');
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!in_array($mime, self::TYPES, true)) {
            throw new \InvalidArgumentException('Atļauti tikai JPG, PNG vai WEBP attēli.');
        }

        $src = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($file['tmp_name']),
            'image/png' => @imagecreatefrompng($file['tmp_name']),
            'image/webp' => @imagecreatefromwebp($file['tmp_name']),
        };
        if (!$src) {
            throw new \InvalidArgumentException('Attēlu neizdevās nolasīt.');
        }

        // Kvadrātveida apgriešana no centra (profila foto)
        $w = imagesx($src);
        $h = imagesy($src);
        $side = min($w, $h);
        $size = min($maxSize, $side);
        $dst = imagecreatetruecolor($size, $size);
        imagecopyresampled($dst, $src, 0, 0, (int) (($w - $side) / 2), (int) (($h - $side) / 4), $size, $size, $side, $side);

        ob_start();
        imagewebp($dst, null, 82);
        $bytes = (string) ob_get_clean();
        imagedestroy($src);
        imagedestroy($dst);

        $name = trim($folder, '/') . '/' . bin2hex(random_bytes(12)) . '.webp';
        return self::store($name, $bytes, 'image/webp');
    }

    private static function store(string $path, string $bytes, string $mime): string
    {
        $cfg = config('app.storage');
        if ($cfg['supabase_url'] && $cfg['supabase_key']) {
            $url = "{$cfg['supabase_url']}/storage/v1/object/{$cfg['bucket']}/{$path}";
            $headers = ['apikey: ' . $cfg['supabase_key'], 'Content-Type: ' . $mime, 'x-upsert: true', 'Cache-Control: max-age=31536000'];
            // Vecā "service_role" atslēga ir JWT → jāsūta arī kā Bearer. Jaunā "sb_secret_…" tiek sūtīta tikai kā apikey.
            if (str_starts_with($cfg['supabase_key'], 'eyJ')) {
                $headers[] = 'Authorization: Bearer ' . $cfg['supabase_key'];
            }
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $bytes,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 20,
                CURLOPT_HTTPHEADER => $headers,
            ]);
            $res = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($code >= 300) {
                error_log("Supabase upload failed ($code): $res");
                throw new \RuntimeException('Neizdevās saglabāt attēlu. Mēģini vēlreiz.');
            }
            return "{$cfg['supabase_url']}/storage/v1/object/public/{$cfg['bucket']}/{$path}";
        }

        $full = BASE_PATH . '/public/uploads/' . $path;
        if (!is_dir(dirname($full))) {
            mkdir(dirname($full), 0775, true);
        }
        file_put_contents($full, $bytes);
        return '/uploads/' . $path;
    }
}
