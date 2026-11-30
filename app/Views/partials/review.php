<?php /** @var array $r @var array $t */ ?>
<article class="py-6 border-t border-sand first:border-0 first:pt-0">
  <header class="flex items-start gap-3">
    <?= avatar_html($r['student_avatar'], $r['student_name'], 'w-10 h-10') ?>
    <div class="flex-1 min-w-0">
      <div class="flex items-center justify-between gap-2 flex-wrap">
        <p class="font-semibold text-[15px]"><?= e(short_name($r['student_name'])) ?></p>
        <span class="flex text-mustard" aria-label="Vērtējums <?= (int) $r['rating'] ?> no 5"><?= str_repeat(icon('star', 'text-[16px]', true), (int) $r['rating']) ?><?= str_repeat(icon('star', 'text-[16px] text-sand-300', true), 5 - (int) $r['rating']) ?></span>
      </div>
      <p class="text-xs text-muted"><?= e($r['subject_label'] ?? '') ?> · <?= e(time_ago($r['created_at'])) ?></p>
    </div>
  </header>
  <p class="text-body mt-3 leading-relaxed"><?= nl2br(e($r['body'])) ?></p>
  <?php if (!empty($r['tutor_reply'])): ?>
    <div class="mt-4 ml-4 pl-4 border-l-2 border-sage/40">
      <p class="text-xs font-semibold text-sage-dark flex items-center gap-1"><?= icon('reply', 'text-[16px]') ?><?= e(first_name($t['name'])) ?> atbildēja:</p>
      <p class="text-sm text-body mt-1"><?= nl2br(e($r['tutor_reply'])) ?></p>
    </div>
  <?php endif ?>
</article>
