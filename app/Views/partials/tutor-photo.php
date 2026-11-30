<?php
/** Skolotāja foto vai stilīgs iniciāļu aizstājējs. @var array $t @var string $class */
$class ??= 'w-full h-full';
$gradients = ['from-ink-100 to-sand-100 text-ink', 'from-sage-soft to-sand-50 text-sage-ink', 'from-mustard-soft to-sand-50 text-mustard-ink', 'from-coral-soft to-sand-50 text-coral-ink'];
?>
<?php if (!empty($t['avatar'])): ?>
  <img src="<?= e($t['avatar']) ?>" alt="<?= e($t['name']) ?>" class="<?= e($class) ?> object-cover" loading="lazy" decoding="async">
<?php else: ?>
  <div class="<?= e($class) ?> bg-gradient-to-br <?= $gradients[crc32($t['name']) % 4] ?> flex items-center justify-center" role="img" aria-label="<?= e($t['name']) ?>">
    <span class="font-serif text-[clamp(1.5rem,5vw,3.5rem)] font-semibold opacity-80"><?= e(initials($t['name'])) ?></span>
  </div>
<?php endif ?>
