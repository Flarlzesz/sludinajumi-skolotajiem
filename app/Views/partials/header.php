<?php
use App\Models\Conversation;

$user = auth();
$unread = $user ? Conversation::unreadCount((int) $user['id']) : 0;
$nav = [
    ['/skolotaji', 'Meklēt skolotāju'],
    ['/prieksmeti', 'Priekšmeti'],
    ['/pieprasijumi', 'Skolēnu pieprasījumi'],
    ['/ka-tas-strada', 'Kā tas strādā'],
];
$cta = match ($user['role'] ?? null) {
    'tutor' => ['/panelis/sludinajumi', 'Mani sludinājumi'],
    'student' => ['/pieprasijumi/jauns', 'Publicēt pieprasījumu'],
    'admin' => ['/admin', 'Administrācija'],
    default => ['/registreties?loma=skolotajs', 'Pievienot sludinājumu'],
};
?>
<header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-sand" data-header>
  <div class="container flex items-center justify-between gap-6 h-16 md:h-[72px]">
    <a href="/" class="flex items-center gap-2.5 shrink-0 group" aria-label="Mācītava — sākums">
      <img src="/assets/img/logo-mark.svg" alt="" class="w-9 h-9 transition-transform duration-300 group-hover:-rotate-6" width="36" height="36">
      <span class="font-serif text-[22px] font-semibold tracking-tight text-ink">Mācītava</span>
    </a>

    <nav class="hidden xl:flex items-center gap-1" aria-label="Galvenā navigācija">
      <?php foreach ($nav as [$href, $label]): $active = is_active($href); ?>
        <a href="<?= $href ?>" class="relative whitespace-nowrap px-3.5 py-2 rounded-full text-sm font-medium transition-colors <?= $active ? 'text-ink bg-sand-50' : 'text-body hover:text-ink hover:bg-sand-50' ?>" <?= $active ? 'aria-current="page"' : '' ?>><?= $label ?></a>
      <?php endforeach ?>
    </nav>

    <div class="flex items-center gap-2">
      <?php if (!$user): ?>
        <a href="/ienakt" class="hidden sm:inline-flex btn btn-sm text-ink hover:bg-sand-50">Ienākt</a>
      <?php else: ?>
        <a href="/panelis/zinas" class="relative btn btn-icon text-ink hover:bg-sand-50 hidden md:inline-flex" aria-label="Ziņas<?= $unread ? " ($unread jaunas)" : '' ?>">
          <?= icon('chat_bubble') ?>
          <span data-unread-badge class="<?= $unread ? '' : 'hidden' ?> absolute top-1 right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-coral text-white text-[10px] font-bold flex items-center justify-center"><?= $unread ?></span>
        </a>
      <?php endif ?>

      <a href="<?= $cta[0] ?>" class="btn btn-sm btn-primary hidden sm:inline-flex"><?= $cta[1] ?></a>

      <?php if ($user): ?>
        <div class="relative" data-dropdown>
          <button type="button" class="flex items-center gap-2 rounded-full p-0.5 pr-2 hover:bg-sand-50 transition" data-dropdown-toggle aria-expanded="false" aria-haspopup="menu" aria-label="Konta izvēlne">
            <?= avatar_html($user['avatar'], $user['name'], 'w-9 h-9 ring-2 ring-sand') ?>
            <?= icon('expand_more', 'text-muted text-[18px] hidden md:inline-block') ?>
          </button>
          <div class="hidden absolute right-0 mt-2 w-64 card shadow-pop p-2 origin-top-right" data-dropdown-menu role="menu">
            <div class="px-3 py-2.5 border-b border-sand mb-1">
              <p class="font-semibold text-sm truncate"><?= e($user['name']) ?></p>
              <p class="text-xs text-muted truncate"><?= e($user['email']) ?></p>
            </div>
            <?php
            $items = [['/panelis', 'dashboard', 'Pārskats'], ['/panelis/zinas', 'chat_bubble', 'Ziņas'], ['/panelis/rezervacijas', 'event', 'Rezervācijas']];
            if ($user['role'] === 'tutor') {
                $items[] = ['/panelis/sludinajumi', 'campaign', 'Mani sludinājumi'];
            } elseif ($user['role'] === 'student') {
                $items[] = ['/panelis/izlase', 'favorite', 'Izlase'];
            } else {
                $items[] = ['/admin', 'admin_panel_settings', 'Administrācija'];
            }
            $items[] = ['/panelis/iestatijumi', 'settings', 'Iestatījumi'];
            foreach ($items as [$href, $ic, $label]): ?>
              <a href="<?= $href ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm hover:bg-sand-50" role="menuitem"><?= icon($ic, 'text-muted text-[20px]') ?><?= $label ?></a>
            <?php endforeach ?>
            <form method="post" action="/iziet" class="border-t border-sand mt-1 pt-1">
              <?= csrf_field() ?>
              <button class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm hover:bg-sand-50 text-coral-dark" role="menuitem"><?= icon('logout', 'text-[20px]') ?>Iziet</button>
            </form>
          </div>
        </div>
      <?php endif ?>

      <button type="button" class="xl:hidden btn btn-icon text-ink hover:bg-sand-50" data-menu-open aria-label="Atvērt izvēlni" aria-controls="mobile-menu" aria-expanded="false"><?= icon('menu') ?></button>
    </div>
  </div>

  <!-- Mobilā izvēlne -->
  <div id="mobile-menu" class="hidden xl:hidden fixed inset-0 z-50" data-menu>
    <div class="absolute inset-0 bg-ink/35 backdrop-blur-sm" data-menu-close></div>
    <div class="absolute right-0 top-0 h-full w-[86%] max-w-sm bg-cream shadow-pop flex flex-col" data-menu-panel>
      <div class="flex items-center justify-between px-5 h-16 border-b border-sand">
        <span class="font-serif text-xl font-semibold">Izvēlne</span>
        <button type="button" class="btn btn-icon hover:bg-sand-100" data-menu-close aria-label="Aizvērt izvēlni"><?= icon('close') ?></button>
      </div>
      <nav class="flex-1 overflow-y-auto p-4 space-y-1">
        <?php foreach ($nav as [$href, $label]): ?>
          <a href="<?= $href ?>" class="block px-4 py-3 rounded-xl text-[15px] font-medium <?= is_active($href) ? 'bg-white shadow-card' : 'hover:bg-white' ?>"><?= $label ?></a>
        <?php endforeach ?>
        <a href="/skolotajiem" class="block px-4 py-3 rounded-xl text-[15px] font-medium hover:bg-white">Skolotājiem</a>
      </nav>
      <div class="p-4 border-t border-sand space-y-2">
        <a href="<?= $cta[0] ?>" class="btn btn-primary w-full"><?= $cta[1] ?></a>
        <?php if (!$user): ?><a href="/ienakt" class="btn btn-ghost w-full">Ienākt</a><?php endif ?>
      </div>
    </div>
  </div>
</header>
