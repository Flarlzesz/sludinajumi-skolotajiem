<?php /** @var App\Core\View $this */ $this->title = 'Mani pieprasījumi'; ?>
<div class="flex items-end justify-between gap-4">
  <div><h1 class="font-serif text-[2rem] md:text-h1">Mani pieprasījumi</h1><p class="text-body mt-1">Skolotāju atbildes saņemsi ziņās.</p></div>
  <a href="/pieprasijumi/jauns" class="btn btn-accent"><?= icon('add', 'text-[18px]') ?>Jauns</a>
</div>
<div class="mt-8 space-y-3">
  <?php foreach ($requests as $r): ?>
    <a href="/pieprasijumi/<?= (int) $r['id'] ?>" class="card card-hover p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <span><span class="block font-semibold"><?= e($r['title']) ?></span><span class="block text-sm text-muted"><?= e($r['subject']) ?> · <?= e(time_ago($r['created_at'])) ?></span></span>
      <span class="flex gap-2"><span class="tag <?= $r['status'] === 'open' ? 'tag-sage' : 'tag-sand' ?>"><?= $r['status'] === 'open' ? 'Aktīvs' : 'Slēgts' ?></span><span class="tag tag-ink"><?= plural((int) $r['offers_count'], 'piedāvājumu', 'piedāvājums', 'piedāvājumi') ?></span></span>
    </a>
  <?php endforeach ?>
  <?php if (!$requests): ?><?= $this->partial('empty-state', ['icon' => 'assignment', 'title' => 'Pieprasījumu nav', 'text' => 'Apraksti, ko vēlies apgūt, un skolotāji paši piedāvās nodarbības.', 'action' => 'Publicēt pieprasījumu', 'actionUrl' => '/pieprasijumi/jauns']) ?><?php endif ?>
</div>
