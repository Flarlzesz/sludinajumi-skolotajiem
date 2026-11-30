<?php
/** @var array $b @var string $role @var bool $actions */
use App\Models\Booking;

$actions ??= true;
$other = $role === 'tutor' ? ['name' => $b['student_name'], 'avatar' => $b['student_avatar']] : ['name' => $b['tutor_name'], 'avatar' => $b['tutor_avatar']];
[$statusLabel, $statusClass] = Booking::STATUS[$b['status']];
$day = lv_relative_day($b['starts_at']);
?>
<div class="card p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-4">
  <div class="flex items-center gap-4 flex-1 min-w-0">
    <div class="w-16 shrink-0 rounded-xl bg-sand-50 text-center py-2">
      <p class="text-[10px] uppercase tracking-wider text-muted font-semibold"><?= e(in_array($day, ['Šodien', 'Rīt', 'Vakar'], true) ? $day : LV_DAYS_ABBR[(int) date('N', strtotime($b['starts_at']))]) ?></p>
      <p class="font-serif text-lg font-semibold leading-tight"><?= date('H:i', strtotime($b['starts_at'])) ?></p>
      <?php if (!in_array($day, ['Šodien', 'Rīt', 'Vakar'], true)): ?><p class="text-[11px] text-muted"><?= date('j', strtotime($b['starts_at'])) ?>. <?= LV_MONTHS_SHORT[(int) date('n', strtotime($b['starts_at']))] ?></p><?php endif ?>
    </div>
    <?= avatar_html($other['avatar'], $other['name'], 'w-11 h-11 hidden sm:inline-flex') ?>
    <div class="min-w-0">
      <p class="font-semibold flex items-center gap-2 flex-wrap">
        <?php if ($role === 'student' && $b['tutor_slug']): ?><a href="/skolotajs/<?= e($b['tutor_slug']) ?>" class="hover:text-coral"><?= e($other['name']) ?></a><?php else: ?><?= e($other['name']) ?><?php endif ?>
        <span class="tag <?= $statusClass ?>"><?= $statusLabel ?></span>
        <?php if ($b['is_trial']): ?><span class="tag tag-coral">Izmēģinājums</span><?php endif ?>
      </p>
      <p class="text-sm text-body"><?= e($b['subject'] ?? 'Nodarbība') ?> · <?= (int) $b['duration_min'] ?> min · <?= $b['is_trial'] ? 'bez maksas' : money($b['price']) ?></p>
      <p class="text-xs text-muted flex items-center gap-1 mt-0.5"><?= icon(format_icon($b['format']), 'text-[15px]') ?><?= format_label($b['format']) ?></p>
      <?php if ($b['note']): ?><p class="text-sm text-body mt-2 italic line-clamp-2">„<?= e($b['note']) ?>”</p><?php endif ?>
    </div>
  </div>
  <?php if ($actions): ?>
    <div class="flex flex-wrap gap-2 sm:justify-end">
      <?php if ($b['status'] === 'pending' && $role === 'tutor' && !$b['is_past']): ?>
        <form method="post" action="/panelis/rezervacijas/<?= (int) $b['id'] ?>/apstiprinat"><?= csrf_field() ?><button class="btn btn-sm btn-accent"><?= icon('check', 'text-[18px]') ?>Apstiprināt</button></form>
        <form method="post" action="/panelis/rezervacijas/<?= (int) $b['id'] ?>/noraidit" data-confirm="Noraidīt šo rezervāciju?"><?= csrf_field() ?><button class="btn btn-sm btn-soft">Noraidīt</button></form>
      <?php endif ?>
      <?php if ($b['status'] === 'confirmed' && !$b['is_past']): ?>
        <a href="/panelis/rezervacijas/<?= (int) $b['id'] ?>/kalendars.ics" class="btn btn-sm btn-ghost bg-white" title="Pievienot kalendāram"><?= icon('calendar_add_on', 'text-[18px]') ?><span class="hidden xl:inline">Kalendārs</span></a>
      <?php endif ?>
      <?php if (in_array($b['status'], ['pending', 'confirmed'], true) && !$b['is_past'] && !($b['status'] === 'pending' && $role === 'tutor')): ?>
        <form method="post" action="/panelis/rezervacijas/<?= (int) $b['id'] ?>/atcelt" data-confirm="Vai tiešām atcelt nodarbību?"><?= csrf_field() ?><button class="btn btn-sm btn-soft">Atcelt</button></form>
      <?php endif ?>
      <?php if ($role === 'student' && $b['status'] === 'confirmed' && $b['is_past'] && !$b['review_id']): ?>
        <a href="/panelis/rezervacijas#novertet-<?= (int) $b['id'] ?>" class="btn btn-sm btn-primary"><?= icon('star', 'text-[18px]') ?>Novērtēt</a>
      <?php endif ?>
    </div>
  <?php endif ?>
</div>
