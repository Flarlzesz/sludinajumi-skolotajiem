<?php
use App\Core\Session;

$flashes = Session::flashes();
$styles = [
    'success' => ['check_circle', 'text-sage-dark'],
    'error' => ['error', 'text-coral-dark'],
    'info' => ['info', 'text-ink'],
];
?>
<div class="fixed top-20 right-4 left-4 sm:left-auto z-[60] flex flex-col gap-2 sm:w-96 pointer-events-none" data-toasts aria-live="polite">
  <?php foreach ($flashes as $f): [$ic, $color] = $styles[$f['type']] ?? $styles['info']; ?>
    <div class="pointer-events-auto card shadow-pop px-4 py-3 flex items-start gap-3 animate-fade-up" data-toast>
      <?= icon($ic, "$color mt-0.5", true) ?>
      <p class="text-sm flex-1"><?= e($f['message']) ?></p>
      <button type="button" class="text-muted hover:text-ink" data-toast-close aria-label="Aizvērt"><?= icon('close', 'text-[18px]') ?></button>
    </div>
  <?php endforeach ?>
</div>
