<?php
$user = auth();
$items = [
    ['/', 'home', 'Sākums', is_active('/', true)],
    ['/skolotaji', 'search', 'Meklēt', is_active('/skolotaji')],
    [$user && $user['role'] === 'tutor' ? '/panelis/sludinajumi' : '/panelis/izlase', $user && $user['role'] === 'tutor' ? 'campaign' : 'favorite', $user && $user['role'] === 'tutor' ? 'Sludinājumi' : 'Izlase', is_active('/panelis/izlase') || is_active('/panelis/sludinajumi')],
    ['/panelis/zinas', 'chat_bubble', 'Ziņas', is_active('/panelis/zinas')],
    [$user ? '/panelis' : '/ienakt', 'person', $user ? 'Profils' : 'Ienākt', is_active('/panelis', true) || is_active('/ienakt')],
];
?>
<nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-sand pb-[env(safe-area-inset-bottom)]" aria-label="Mobilā navigācija" data-mobile-nav>
  <ul class="grid grid-cols-5">
    <?php foreach ($items as [$href, $ic, $label, $active]): ?>
      <li>
        <a href="<?= $href ?>" class="flex flex-col items-center gap-0.5 py-2 text-[11px] font-medium <?= $active ? 'text-ink' : 'text-muted' ?>" <?= $active ? 'aria-current="page"' : '' ?>>
          <span class="flex items-center justify-center w-12 h-7 rounded-full <?= $active ? 'bg-ink-100' : '' ?>"><?= icon($ic, 'text-[22px]', $active) ?></span>
          <?= $label ?>
        </a>
      </li>
    <?php endforeach ?>
  </ul>
</nav>
