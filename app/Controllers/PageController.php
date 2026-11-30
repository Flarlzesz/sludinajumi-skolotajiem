<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database as DB;

final class PageController extends Controller
{
    public function show(string $page): never
    {
        $this->view("pages/$page");
    }

    public function sitemap(): never
    {
        $base = config('app.url');
        $urls = ['/', '/skolotaji', '/prieksmeti', '/pieprasijumi', '/ka-tas-strada', '/skolotajiem', '/par-mums', '/buj', '/kontakti'];
        foreach (DB::all('SELECT slug FROM subjects') as $s) {
            $urls[] = '/skolotaji/' . $s['slug'];
        }
        foreach (DB::all("SELECT slug FROM tutor_profiles WHERE status = 'active'") as $t) {
            $urls[] = '/skolotajs/' . $t['slug'];
        }
        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $u) {
            echo '<url><loc>' . e($base . $u) . '</loc></url>';
        }
        echo '</urlset>';
        exit;
    }

    public function robots(): never
    {
        header('Content-Type: text/plain; charset=utf-8');
        echo "User-agent: *\nDisallow: /panelis\nDisallow: /admin\nDisallow: /api/\nSitemap: " . config('app.url') . "/sitemap.xml\n";
        exit;
    }
}
