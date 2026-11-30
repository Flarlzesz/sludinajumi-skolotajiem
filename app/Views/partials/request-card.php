<?php
/** @var array $r @var array $offered */
use App\Models\StudentRequest;
use App\Models\Taxonomy;

$tagClass = match ($r['tag']) {
    'Steidzams' => 'tag-sand', 'Eksāmens', 'Valsts CE' => 'tag-coral', 'Iesācējs' => 'tag-sand', default => 'tag-ink',
};
$done = in_array((int) $r['id'], $offered ?? [], true);
?>
<article class="group card card-hover p-5 sm:p-6 flex flex-col relative">
  <div class="flex items-center justify-between gap-2">
    <span class="flex items-center gap-2 text-sm font-medium">
      <span class="w-8 h-8 rounded-lg <?= Taxonomy::colorClasses($r['color']) ?> flex items-center justify-center"><?= icon($r['icon'], 'text-[18px]') ?></span>
      <?= e($r['subject']) ?><?= $r['level'] ? ' · ' . e($r['level']) : '' ?>
    </span>
    <?php if ($r['tag']): ?><span class="tag <?= $tagClass ?>"><?= e($r['tag']) ?></span><?php endif ?>
  </div>
  <h3 class="font-serif text-xl font-semibold leading-snug mt-4">
    <a href="/pieprasijumi/<?= (int) $r['id'] ?>" class="after:absolute after:inset-0 hover:text-coral transition-colors"><?= e($r['title']) ?></a>
  </h3>
  <ul class="mt-3 space-y-1.5 text-[13px] text-body">
    <li class="flex items-center gap-2"><?= icon($r['format'] === 'online' ? 'language' : 'location_on', 'text-[17px] text-muted') ?><?= e(StudentRequest::FORMATS[$r['format']]) ?><?= $r['city'] ? ' (' . e($r['city']) . ')' : '' ?><?= $r['frequency'] ? ' · ' . e($r['frequency']) : '' ?><?= $r['preferred_time'] ? ' · ' . e($r['preferred_time']) : '' ?></li>
    <?php if ($r['budget_max']): ?><li class="flex items-center gap-2"><?= icon('payments', 'text-[17px] text-muted') ?>Budžets: <b>līdz <?= money($r['budget_max']) ?> / st.</b></li><?php endif ?>
  </ul>
  <div class="flex items-center justify-between text-xs mt-5 pt-4 border-t border-sand">
    <span class="flex items-center gap-1 text-muted"><?= icon('schedule', 'text-[15px]') ?><?= e(time_ago($r['created_at'])) ?></span>
    <span class="flex items-center gap-1.5 text-sage-dark font-medium"><span class="w-1.5 h-1.5 rounded-full bg-sage"></span><?= plural((int) $r['offers_count'], 'skolotāju', 'skolotājs', 'skolotāji') ?> atsaucās</span>
  </div>
  <span class="btn <?= $done ? 'btn-soft' : 'btn-primary' ?> w-full mt-4 pointer-events-none"><?= $done ? icon('check', 'text-[18px]') . 'Tu jau atsaucies' : 'Piedāvāt nodarbības ' . icon('arrow_forward', 'text-[18px]') ?></span>
</article>
