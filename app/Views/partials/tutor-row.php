<?php
/** Horizontāla kartīte meklēšanas rezultātos. @var array $t @var array $favIds @var ?array $activeSubject */
$url = '/skolotajs/' . $t['slug'];
$formats = array_filter(['online' => $t['teaches_online'], 'in_person' => $t['teaches_in_person'], 'at_student' => $t['teaches_at_student']]);
$place = $t['city'] . ($t['area_label'] ? ', ' . $t['area_label'] : '');
$featured = $t['is_featured'];
?>
<article class="group relative card card-hover p-4 sm:p-5 <?= $featured ? 'ring-1 ring-mustard/60 bg-gradient-to-br from-mustard-soft/40 to-white' : '' ?>">
  <?php if ($featured): ?>
    <span class="absolute -top-2.5 left-5 tag bg-mustard text-mustard-ink shadow-card"><?= icon('workspace_premium', 'text-[14px]', true) ?>Izcelts skolotājs</span>
  <?php endif ?>
  <div class="flex gap-4 sm:gap-5">
    <a href="<?= e($url) ?>" class="relative shrink-0 w-24 h-24 sm:w-32 sm:h-32 rounded-xl overflow-hidden bg-sand-100" tabindex="-1" aria-hidden="true">
      <?= $this->partial('tutor-photo', ['t' => $t]) ?>
    </a>

    <div class="flex-1 min-w-0">
      <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
          <h3 class="font-serif text-xl sm:text-[22px] font-semibold leading-tight flex items-center gap-1.5 flex-wrap">
            <a href="<?= e($url) ?>" class="hover:text-coral transition-colors"><?= e($t['name']) ?></a>
            <?php if ($t['is_verified']): ?><span title="Pārbaudīts skolotājs"><?= icon('verified', 'text-sage text-[20px]', true) ?></span><?php endif ?>
          </h3>
          <?php if ($t['headline']): ?>
            <p class="font-serif italic text-[15px] sm:text-base text-body mt-1 line-clamp-2">„<?= e($t['headline']) ?>”</p>
          <?php endif ?>
        </div>
        <div class="text-right shrink-0 hidden sm:block">
          <p class="text-xs text-muted">no</p>
          <p class="text-[22px] font-semibold leading-none mt-0.5"><?= money($t['min_price']) ?></p>
          <p class="text-xs text-muted mt-1">/ 60 min</p>
        </div>
      </div>

      <div class="flex flex-wrap gap-1.5 mt-3">
        <?php foreach (array_slice($t['subjects'], 0, 3) as $s): ?>
          <span class="tag tag-ink"><?= e($s['name']) ?></span>
        <?php endforeach ?>
        <?php if ($t['levels']): ?>
          <span class="tag tag-sand"><?= e(implode(', ', array_slice($t['levels'], 0, 3))) ?></span>
        <?php endif ?>
        <?php if ($t['offers_trial']): ?>
          <span class="tag tag-sage"><?= icon('redeem', 'text-[14px]') ?>Bezmaksas izmēģinājums</span>
        <?php endif ?>
      </div>

      <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 mt-3 text-[13px] text-muted">
        <?php if ($t['reviews_count'] > 0): ?>
          <span class="flex items-center gap-1 text-ink"><?= icon('star', 'text-mustard text-[17px]', true) ?><b class="font-semibold"><?= rating($t['avg_rating']) ?></b><span class="text-muted">(<?= plural((int) $t['reviews_count'], 'atsauksmju', 'atsauksme', 'atsauksmes') ?>)</span></span>
        <?php endif ?>
        <span class="flex items-center gap-1"><?= icon('school', 'text-[17px]') ?><?= plural((int) $t['lessons_count'], 'nodarbību', 'nodarbība', 'nodarbības') ?></span>
        <span class="flex items-center gap-1"><?= icon('location_on', 'text-[17px]') ?><?= e($place) ?></span>
        <span class="flex items-center gap-1"><?= icon(isset($formats['online']) && count($formats) === 1 ? 'videocam' : 'devices', 'text-[17px]') ?><?= e(implode(' / ', array_map('format_label', array_keys($formats)))) ?></span>
      </div>
    </div>
  </div>

  <div class="flex items-center justify-between gap-2 mt-4 pt-4 border-t border-sand/70 sm:border-0 sm:pt-0 sm:mt-1 sm:justify-end">
    <p class="sm:hidden"><span class="text-xs text-muted">no</span> <b class="text-lg"><?= money($t['min_price']) ?></b><span class="text-xs text-muted"> / 60 min</span></p>
    <div class="flex items-center gap-2">
      <?= $this->partial('fav-button', ['tutorId' => $t['id'], 'active' => in_array((int) $t['id'], $favIds, true), 'class' => 'relative']) ?>
      <a href="<?= e($url) ?>#rakstit" class="btn btn-sm btn-soft hidden sm:inline-flex">Rakstīt</a>
      <a href="<?= e($url) ?>" class="btn btn-sm btn-accent">Skatīt profilu</a>
    </div>
  </div>
</article>
