<?php /** @var App\Core\View $this */ $this->title = 'Pieprasījumi'; ?>
<h1 class="font-serif text-[2rem] md:text-h1">Skolēnu pieprasījumi</h1>
<p class="text-body mt-1">Atvērtie pieprasījumi tavos priekšmetos. <a href="/pieprasijumi" class="link">Skatīt visus</a></p>
<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-5 mt-8">
  <?php foreach ($matching as $r): ?><?= $this->partial('request-card', ['r' => $r, 'offered' => []]) ?><?php endforeach ?>
</div>
<?php if (!$matching): ?><?= $this->partial('empty-state', ['icon' => 'inbox', 'title' => 'Jaunu pieprasījumu nav', 'text' => 'Kad skolēni publicēs pieprasījumus tavos priekšmetos, tie parādīsies šeit.']) ?><?php endif ?>
<?php if ($offered): ?>
  <h2 class="font-serif text-h4 mt-12 mb-3">Mani piedāvājumi</h2>
  <div class="card divide-y divide-sand">
    <?php foreach ($offered as $o): ?>
      <a href="/pieprasijumi/<?= (int) $o['id'] ?>" class="flex items-center justify-between gap-3 p-4 hover:bg-sand-50">
        <span class="min-w-0"><span class="block font-medium truncate"><?= e($o['title']) ?></span><span class="block text-xs text-muted"><?= e($o['subject']) ?> · atsaucies <?= e(time_ago($o['offered_at'])) ?></span></span>
        <span class="tag <?= $o['status'] === 'open' ? 'tag-sage' : 'tag-sand' ?>"><?= $o['status'] === 'open' ? 'Aktīvs' : 'Slēgts' ?></span>
      </a>
    <?php endforeach ?>
  </div>
<?php endif ?>
