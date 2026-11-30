<?php
/** @var App\Core\Paginator $p */
if ($p->pages <= 1) {
    return;
}
$cur = $p->clampedPage();
?>
<nav class="flex items-center justify-between gap-2 mt-10" aria-label="Lapas">
  <?php if ($cur > 1): ?>
    <a href="<?= e($p->url($cur - 1)) ?>" class="btn btn-sm btn-ghost bg-white" data-page-link><?= icon('chevron_left', 'text-[18px]') ?><span class="hidden sm:inline">Iepriekšējā</span></a>
  <?php else: ?><span></span><?php endif ?>
  <ul class="flex items-center gap-1">
    <?php foreach ($p->window() as $n): ?>
      <?php if ($n === null): ?>
        <li class="px-1 text-muted">…</li>
      <?php else: ?>
        <li><a href="<?= e($p->url($n)) ?>" data-page-link class="w-9 h-9 rounded-full inline-flex items-center justify-center text-sm font-medium transition <?= $n === $cur ? 'bg-ink text-white' : 'hover:bg-white' ?>" <?= $n === $cur ? 'aria-current="page"' : '' ?>><?= $n ?></a></li>
      <?php endif ?>
    <?php endforeach ?>
  </ul>
  <?php if ($cur < $p->pages): ?>
    <a href="<?= e($p->url($cur + 1)) ?>" class="btn btn-sm btn-ghost bg-white" data-page-link><span class="hidden sm:inline">Nākamā</span><?= icon('chevron_right', 'text-[18px]') ?></a>
  <?php else: ?><span></span><?php endif ?>
</nav>
