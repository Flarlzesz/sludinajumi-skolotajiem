<?php /** @var string $icon @var string $title @var string $text @var ?string $action @var ?string $actionUrl */ ?>
<div class="card p-10 text-center flex flex-col items-center">
  <span class="w-16 h-16 rounded-full bg-sand-50 flex items-center justify-center mb-4"><?= icon($icon ?? 'search_off', 'text-[30px] text-muted') ?></span>
  <h3 class="font-serif text-xl font-semibold"><?= e($title) ?></h3>
  <?php if (!empty($text)): ?><p class="text-muted mt-2 max-w-md"><?= e($text) ?></p><?php endif ?>
  <?php if (!empty($action)): ?><a href="<?= e($actionUrl) ?>" class="btn btn-primary mt-6"><?= e($action) ?></a><?php endif ?>
</div>
