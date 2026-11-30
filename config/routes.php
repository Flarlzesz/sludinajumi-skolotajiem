<?php
/** @var App\Core\Router $router */

use App\Controllers\AuthController;
use App\Controllers\BookingController;
use App\Controllers\FavoriteController;
use App\Controllers\HomeController;
use App\Controllers\MessageController;
use App\Controllers\PageController;
use App\Controllers\ReportController;
use App\Controllers\SearchController;
use App\Controllers\StudentRequestController;
use App\Controllers\TutorController;
use App\Controllers\Dashboard\OverviewController;
use App\Controllers\Dashboard\ListingWizardController;
use App\Controllers\Dashboard\ListingController;
use App\Controllers\Dashboard\ReviewController;
use App\Controllers\Dashboard\SettingsController;
use App\Controllers\Admin\AdminController;

// ---------- Publiskās lapas ----------
$router->get('/', [HomeController::class, 'index']);
$router->get('/skolotaji', [SearchController::class, 'index']);
$router->get('/skolotaji/{subject}', [SearchController::class, 'index']);
$router->get('/skolotaji/{subject}/{city}', [SearchController::class, 'index']);
$router->get('/prieksmeti', [SearchController::class, 'subjects']);

$router->get('/skolotajs/{slug}', [TutorController::class, 'show']);
$router->get('/skolotajs/{slug}/atsauksmes', [TutorController::class, 'reviews']);
$router->get('/api/skolotajs/{slug}/laiki', [TutorController::class, 'slots']);
$router->post('/skolotajs/{slug}/rezervet', [BookingController::class, 'store'], ['student']);
$router->post('/skolotajs/{slug}/rakstit', [MessageController::class, 'start'], ['student']);
$router->post('/skolotajs/{slug}/zinot', [ReportController::class, 'store']);
$router->post('/izlase/{id}', [FavoriteController::class, 'toggle'], ['auth']);

$router->get('/pieprasijumi', [StudentRequestController::class, 'index']);
$router->get('/pieprasijumi/jauns', [StudentRequestController::class, 'create'], ['student']);
$router->post('/pieprasijumi', [StudentRequestController::class, 'store'], ['student']);
$router->get('/pieprasijumi/{id}', [StudentRequestController::class, 'show']);
$router->post('/pieprasijumi/{id}/piedavat', [StudentRequestController::class, 'offer'], ['tutor']);
$router->post('/pieprasijumi/{id}/slegt', [StudentRequestController::class, 'close'], ['student']);

foreach (['ka-tas-strada', 'par-mums', 'buj', 'noteikumi', 'privatums', 'sikdatnes', 'skolotajiem', 'kontakti'] as $page) {
    $router->get("/$page", fn ($r) => (new PageController($r))->show($page));
}
$router->get('/sitemap.xml', [PageController::class, 'sitemap']);
$router->get('/robots.txt', [PageController::class, 'robots']);

// ---------- Autentifikācija ----------
$router->group(['guest'], function ($r) {
    $r->get('/ienakt', [AuthController::class, 'loginForm']);
    $r->post('/ienakt', [AuthController::class, 'login']);
    $r->get('/registreties', [AuthController::class, 'registerForm']);
    $r->post('/registreties', [AuthController::class, 'register']);
    $r->get('/aizmirsu-paroli', [AuthController::class, 'forgotForm']);
    $r->post('/aizmirsu-paroli', [AuthController::class, 'forgot']);
    $r->get('/atjaunot-paroli/{token}', [AuthController::class, 'resetForm']);
    $r->post('/atjaunot-paroli/{token}', [AuthController::class, 'reset']);
});
$router->post('/iziet', [AuthController::class, 'logout']);

// ---------- Panelis ----------
$router->group(['auth'], function ($r) {
    $r->get('/panelis', [OverviewController::class, 'index']);
    $r->get('/panelis/izlase', [OverviewController::class, 'favorites']);
    $r->get('/panelis/pieprasijumi', [OverviewController::class, 'requests']);

    $r->get('/panelis/rezervacijas', [BookingController::class, 'index']);
    $r->post('/panelis/rezervacijas/{id}/atsauksme', [ReviewController::class, 'store'], ['student']);
    $r->post('/panelis/rezervacijas/{id}/{action}', [BookingController::class, 'update']);
    $r->get('/panelis/rezervacijas/{id}/kalendars.ics', [BookingController::class, 'ics']);

    $r->get('/panelis/zinas', [MessageController::class, 'index']);
    $r->get('/panelis/zinas/{id}', [MessageController::class, 'show']);
    $r->post('/panelis/zinas/{id}', [MessageController::class, 'send']);
    $r->get('/api/zinas/{id}', [MessageController::class, 'poll']);
    $r->get('/api/neizlasitas', [MessageController::class, 'unread']);

    $r->get('/panelis/iestatijumi', [SettingsController::class, 'index']);
    $r->post('/panelis/iestatijumi', [SettingsController::class, 'update']);
    $r->post('/panelis/iestatijumi/parole', [SettingsController::class, 'password']);
    $r->post('/panelis/iestatijumi/dzest', [SettingsController::class, 'destroy']);
});

$router->group(['tutor'], function ($r) {
    $r->get('/panelis/sludinajums', [ListingWizardController::class, 'start']);
    $r->get('/panelis/sludinajums/{step}', [ListingWizardController::class, 'show']);
    $r->post('/panelis/sludinajums/{step}', [ListingWizardController::class, 'save']);
    $r->get('/panelis/sludinajumi', [ListingController::class, 'index']);
    $r->post('/panelis/sludinajumi/{id}/statuss', [ListingController::class, 'toggle']);
    $r->post('/panelis/profils/statuss', [ListingController::class, 'toggleProfile']);
    $r->get('/panelis/atsauksmes', [ReviewController::class, 'index']);
    $r->post('/panelis/atsauksmes/{id}/atbildet', [ReviewController::class, 'reply']);
});

// ---------- Administrācija ----------
$router->group(['admin'], function ($r) {
    $r->get('/admin', [AdminController::class, 'index']);
    $r->post('/admin/skolotaji/{id}/{field}', [AdminController::class, 'toggleTutor']);
    $r->post('/admin/atsauksmes/{id}/slept', [AdminController::class, 'toggleReview']);
    $r->post('/admin/zinojumi/{id}/atrisinat', [AdminController::class, 'resolveReport']);
});
