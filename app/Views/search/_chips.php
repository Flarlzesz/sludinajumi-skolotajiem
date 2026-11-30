<?php /** @var array $active */ ?>
<?php if ($active): ?>
  <span class="text-xs font-semibold uppercase tracking-wider text-muted mr-1">Filtri:</span>
  <?php foreach ($active as [$label, $href]): ?>
    <a href="<?= e($href) ?>" class="chip h-8 text-[13px] gap-1 pr-2.5 bg-white" data-filter-link><?= e($label) ?><?= icon('close', 'text-[16px] text-muted') ?></a>
  <?php endforeach ?>
  <a href="<?= e(strtok(App\Core\Request::current()->path, '?')) ?>" class="text-[13px] font-medium text-coral-dark hover:underline ml-1" data-filter-link>Notīrīt visu</a>
<?php endif ?>
