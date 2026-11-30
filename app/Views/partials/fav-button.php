<?php
/** @var int $tutorId @var bool $active @var string $class */
$class ??= 'absolute top-3 right-3';
?>
<form method="post" action="/izlase/<?= (int) $tutorId ?>" class="<?= e($class) ?> z-10" data-fav-form>
  <?= csrf_field() ?>
  <button type="submit" class="w-9 h-9 rounded-full bg-white/90 backdrop-blur shadow-card flex items-center justify-center transition hover:scale-110 active:scale-95 <?= $active ? 'text-coral' : 'text-body hover:text-coral' ?>"
          aria-pressed="<?= $active ? 'true' : 'false' ?>" aria-label="<?= $active ? 'Izņemt no izlases' : 'Saglabāt izlasē' ?>" data-fav-button>
    <?= icon('favorite', 'text-[20px]', $active) ?>
  </button>
</form>
