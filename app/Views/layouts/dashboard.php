<?php
/** @var App\Core\View $this */
use App\Models\Conversation;
use App\Core\Database as DB;

$this->noindex = true;
$u = auth();
$unread = Conversation::unreadCount((int) $u['id']);
$pending = $u['role'] === 'tutor' ? (int) DB::value("SELECT count(*) FROM bookings WHERE tutor_id = ? AND status = 'pending' AND starts_at > now()", [$u['id']]) : 0;
$nav = match ($u['role']) {
    'tutor' => [
        ['/panelis', 'dashboard', 'Pārskats', 0, true],
        ['/panelis/sludinajumi', 'campaign', 'Mani sludinājumi', 0, false],
        ['/panelis/rezervacijas', 'event', 'Rezervācijas', $pending, false],
        ['/panelis/pieprasijumi', 'assignment', 'Pieprasījumi', 0, false],
        ['/panelis/zinas', 'chat_bubble', 'Ziņas', $unread, false],
        ['/panelis/atsauksmes', 'reviews', 'Atsauksmes', 0, false],
        ['/panelis/iestatijumi', 'settings', 'Iestatījumi', 0, false],
    ],
    'admin' => [
        ['/admin', 'admin_panel_settings', 'Administrācija', 0, true],
        ['/panelis/zinas', 'chat_bubble', 'Ziņas', $unread, false],
        ['/panelis/iestatijumi', 'settings', 'Iestatījumi', 0, false],
    ],
    default => [
        ['/panelis', 'dashboard', 'Pārskats', 0, true],
        ['/panelis/rezervacijas', 'event', 'Rezervācijas', 0, false],
        ['/panelis/zinas', 'chat_bubble', 'Ziņas', $unread, false],
        ['/panelis/izlase', 'favorite', 'Izlase', 0, false],
        ['/panelis/pieprasijumi', 'assignment', 'Mani pieprasījumi', 0, false],
        ['/panelis/iestatijumi', 'settings', 'Iestatījumi', 0, false],
    ],
};
?>
<!DOCTYPE html>
<html lang="lv">
<head><?= $this->partial('head') ?></head>
<body class="min-h-screen bg-cream">
<?= $this->partial('flash') ?>
<div class="lg:grid lg:grid-cols-[264px_1fr] min-h-screen">
  <aside class="hidden lg:flex flex-col bg-ink text-white/80 sticky top-0 h-screen" aria-label="Paneļa navigācija">
    <a href="/" class="flex items-center gap-2.5 px-6 h-[72px] border-b border-white/10">
      <img src="/assets/img/logo-mark.svg" alt="" class="w-9 h-9 rounded-[11px] ring-1 ring-white/15">
      <span><span class="block font-serif text-xl font-semibold text-white leading-none">Mācītava</span><span class="text-[11px] text-white/50"><?= $u['role'] === 'tutor' ? 'Skolotāja panelis' : ($u['role'] === 'admin' ? 'Administrācija' : 'Mans panelis') ?></span></span>
    </a>
    <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">
      <?php foreach ($nav as [$href, $ic, $label, $badge, $exact]): $on = is_active($href, $exact) || ($href === '/panelis/sludinajumi' && is_active('/panelis/sludinajums')); ?>
        <a href="<?= $href ?>" class="flex items-center gap-3 px-3.5 h-11 rounded-xl text-[14.5px] transition <?= $on ? 'bg-white/10 text-white font-medium' : 'hover:bg-white/5 hover:text-white' ?>" <?= $on ? 'aria-current="page"' : '' ?>>
          <?= icon($ic, 'text-[21px] ' . ($on ? 'text-mustard' : ''), $on) ?><span class="flex-1"><?= $label ?></span>
          <?php if ($badge): ?><span class="min-w-[22px] h-[22px] px-1.5 rounded-full bg-coral text-white text-[11px] font-bold flex items-center justify-center"><?= $badge ?></span><?php endif ?>
        </a>
      <?php endforeach ?>
    </nav>
    <?php if ($u['role'] === 'tutor'): ?>
      <div class="mx-3 mb-3 rounded-2xl bg-gradient-to-br from-coral-soft to-mustard-soft text-ink p-4">
        <p class="flex items-center gap-1.5 font-semibold text-sm"><?= icon('auto_awesome', 'text-coral text-[18px]') ?>Izcelts profils</p>
        <p class="text-xs text-body mt-1">Izceltie skolotāji redzami meklēšanas augšā un sākumlapā.</p>
        <a href="/skolotajiem" class="btn btn-sm btn-primary w-full mt-3">Uzzināt vairāk</a>
      </div>
    <?php endif ?>
    <div class="flex items-center gap-3 px-4 py-4 border-t border-white/10">
      <?= avatar_html($u['avatar'], $u['name'], 'w-10 h-10 ring-2 ring-white/15') ?>
      <div class="flex-1 min-w-0"><p class="text-sm text-white font-medium truncate"><?= e($u['name']) ?></p><p class="text-xs text-white/50 truncate"><?= e($u['email']) ?></p></div>
      <form method="post" action="/iziet"><?= csrf_field() ?><button class="w-9 h-9 rounded-lg hover:bg-white/10 flex items-center justify-center" aria-label="Iziet" title="Iziet"><?= icon('logout', 'text-[20px]') ?></button></form>
    </div>
  </aside>

  <div class="min-w-0 flex flex-col">
    <header class="sticky top-0 z-30 bg-cream/90 backdrop-blur border-b border-sand">
      <div class="flex items-center gap-3 px-5 md:px-8 h-16">
        <a href="/" class="lg:hidden flex items-center gap-2"><img src="/assets/img/logo-mark.svg" alt="" class="w-8 h-8"></a>
        <nav class="lg:hidden flex-1 flex gap-1 overflow-x-auto no-scrollbar">
          <?php foreach ($nav as [$href, $ic, $label, $badge, $exact]): $on = is_active($href, $exact); ?>
            <a href="<?= $href ?>" class="shrink-0 h-9 px-3 rounded-full text-[13px] font-medium inline-flex items-center gap-1 <?= $on ? 'bg-ink text-white' : 'text-body bg-white border border-sand' ?>"><?= $label ?><?php if ($badge): ?><span class="w-4 h-4 rounded-full bg-coral text-white text-[10px] flex items-center justify-center"><?= $badge ?></span><?php endif ?></a>
          <?php endforeach ?>
        </nav>
        <div class="hidden lg:flex flex-1 items-center gap-2 text-sm text-muted"><?= icon('calendar_today', 'text-[18px]') ?><?= e(ucfirst(lv_weekday('now')) . ', ' . lv_date('now')) ?></div>
        <a href="/skolotaji" class="hidden md:inline-flex btn btn-sm btn-ghost bg-white"><?= icon('search', 'text-[18px]') ?>Meklēt skolotājus</a>
        <?php if ($u['role'] === 'tutor'): ?>
          <?php $slug = DB::value('SELECT slug FROM tutor_profiles WHERE user_id = ?', [$u['id']]); ?>
          <a href="/skolotajs/<?= e($slug) ?>" class="hidden md:inline-flex btn btn-sm btn-ghost bg-white" target="_blank"><?= icon('visibility', 'text-[18px]') ?>Mans profils</a>
        <?php endif ?>
      </div>
    </header>
    <main id="saturs" class="flex-1 px-5 md:px-8 py-8 pb-24 md:pb-10 max-w-[1240px] w-full"><?= $content ?></main>
  </div>
</div>
<?= $this->partial('mobile-nav') ?>
<?= $this->partial('scripts', ['scripts' => $this->scripts]) ?>
</body>
</html>
