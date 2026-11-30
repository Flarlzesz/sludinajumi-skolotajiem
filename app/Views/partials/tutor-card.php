<?php
/** Vertikāla skolotāja kartīte (sākumlapa, līdzīgie, izlase). @var array $t @var array $favIds */
use App\Models\Favorite;

$favIds = $favIds ?? Favorite::ids(auth()['id'] ?? null);
$url = '/skolotajs/' . $t['slug'];
$subjects = array_slice(array_column($t['subjects'], 'name'), 0, 2);
$where = $t['city'] . ($t['teaches_online'] ? ' · Tiešsaistē' : '');
?>
<article class="group card card-hover p-3 flex flex-col relative h-full">
  <div class="relative aspect-[4/4.2] rounded-xl overflow-hidden bg-sand-100">
    <a href="<?= e($url) ?>" tabindex="-1" aria-hidden="true" class="block w-full h-full">
      <div class="w-full h-full transition-transform duration-500 group-hover:scale-[1.04]">
        <?= $this->partial('tutor-photo', ['t' => $t]) ?>
      </div>
    </a>
    <?= $this->partial('fav-button', ['tutorId' => $t['id'], 'active' => in_array((int) $t['id'], $favIds, true)]) ?>
    <?php if ($t['is_verified']): ?>
      <span class="absolute bottom-3 left-3 tag bg-sage text-white shadow-card"><?= icon('verified', 'text-[14px]', true) ?>Pārbaudīts</span>
    <?php endif ?>
  </div>

  <div class="px-1.5 pt-4 pb-1 flex flex-col flex-1">
    <div class="flex items-start justify-between gap-2">
      <h3 class="font-serif text-[20px] leading-tight font-semibold">
        <a href="<?= e($url) ?>" class="after:absolute after:inset-0 after:content-[''] focus:outline-none"><?= e($t['name']) ?></a>
      </h3>
      <?php if ($t['reviews_count'] > 0): ?>
        <span class="flex items-center gap-0.5 text-sm shrink-0 mt-0.5"><?= icon('star', 'text-mustard text-[18px]', true) ?><b class="font-semibold"><?= rating($t['avg_rating']) ?></b><span class="text-muted">(<?= (int) $t['reviews_count'] ?>)</span></span>
      <?php endif ?>
    </div>
    <p class="text-sm font-semibold text-sage-dark mt-1"><?= e(implode(' · ', $subjects)) ?></p>
    <p class="flex items-center gap-1 text-[13px] text-muted mt-1.5"><?= icon('location_on', 'text-[16px]') ?><?= e($where) ?></p>
    <?php if ($t['offers_trial']): ?>
      <span class="tag tag-sage mt-3 w-fit"><?= icon('redeem', 'text-[14px]') ?>Bezmaksas izmēģinājums</span>
    <?php endif ?>
    <div class="mt-auto pt-4 flex items-end justify-between border-t border-sand/70 mt-4">
      <p class="pt-3"><span class="text-[13px] text-muted">no</span> <b class="text-lg font-semibold"><?= money($t['min_price']) ?></b><span class="text-[13px] text-muted"> / 60 min</span></p>
      <span class="relative z-10 inline-flex items-center gap-1 text-sm font-medium text-ink group-hover:text-coral transition-colors">Profils <?= icon('arrow_forward', 'text-[18px] transition-transform group-hover:translate-x-0.5') ?></span>
    </div>
  </div>
</article>
