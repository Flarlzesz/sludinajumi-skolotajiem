<?php /** @var int $step */ ?>
<div class="sticky bottom-0 z-20 -mx-5 md:mx-0 mt-8 px-5 md:px-6 py-4 bg-white/95 backdrop-blur border-t md:border md:rounded-card border-sand flex items-center justify-between gap-3 shadow-[0_-8px_24px_-12px_rgba(30,42,74,.12)]">
  <?php if ($step > 1): ?>
    <button name="action" value="back" class="btn btn-sm hover:bg-sand-50" formnovalidate><?= icon('arrow_back', 'text-[18px]') ?>Atpakaļ</button>
  <?php else: ?><span></span><?php endif ?>
  <span class="hidden sm:block text-xs text-muted">Izmaiņas tiek saglabātas automātiski</span>
  <button name="action" value="next" class="btn btn-accent"><?= $step < 5 ? 'Turpināt ' . icon('arrow_forward', 'text-[18px]') : icon('rocket_launch', 'text-[18px]') . ' Publicēt sludinājumu' ?></button>
</div>
