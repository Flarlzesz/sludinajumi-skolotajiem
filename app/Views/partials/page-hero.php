<?php /** @var string $eyebrow @var string $title @var ?string $lead */ ?>
<section class="relative overflow-hidden border-b border-sand bg-gradient-to-b from-white to-cream">
  <div aria-hidden="true" class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-mustard-soft/60 blur-3xl"></div>
  <div class="container relative py-14 md:py-20 max-w-3xl text-center">
    <p class="eyebrow"><?= e($eyebrow) ?></p>
    <h1 class="font-serif text-[2.4rem] md:text-display mt-3"><?= e($title) ?></h1>
    <?php if (!empty($lead)): ?><p class="text-lg text-body mt-4"><?= e($lead) ?></p><?php endif ?>
  </div>
</section>
