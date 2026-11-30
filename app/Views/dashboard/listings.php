<?php /** @var App\Core\View $this */ $this->title = 'Mani sludinājumi'; $p = $profile; ?>
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
  <div><h1 class="font-serif text-[2rem] md:text-h1">Mani sludinājumi</h1><p class="text-body mt-1">Katrs priekšmets ir atsevišķs sludinājums ar savām cenām un līmeņiem.</p></div>
  <a href="/panelis/sludinajums/2" class="btn btn-accent"><?= icon('add', 'text-[18px]') ?>Pievienot priekšmetu</a>
</div>

<div class="card p-5 mt-8 flex flex-col sm:flex-row sm:items-center gap-4">
  <span class="w-12 h-12 rounded-2xl <?= $p['status'] === 'active' ? 'bg-sage-soft text-sage-dark' : 'bg-mustard-soft text-mustard-ink' ?> flex items-center justify-center"><?= icon($p['status'] === 'active' ? 'public' : 'visibility_off', 'text-[24px]') ?></span>
  <div class="flex-1">
    <p class="font-semibold">Profils: <?= ['active' => 'publicēts', 'paused' => 'paslēpts', 'draft' => 'melnraksts'][$p['status']] ?></p>
    <p class="text-sm text-body"><?= $p['status'] === 'active' ? 'Skolēni tevi redz meklēšanā.' : ($p['status'] === 'paused' ? 'Tavs profils nav redzams meklēšanā.' : 'Pabeidz sludinājuma izveidi, lai to publicētu.') ?></p>
  </div>
  <div class="flex gap-2">
    <a href="/panelis/sludinajums" class="btn btn-sm btn-ghost bg-white"><?= icon('edit', 'text-[18px]') ?>Rediģēt</a>
    <?php if ($p['status'] !== 'draft'): ?><form method="post" action="/panelis/profils/statuss"><?= csrf_field() ?><button class="btn btn-sm <?= $p['status'] === 'active' ? 'btn-soft' : 'btn-primary' ?>"><?= $p['status'] === 'active' ? 'Paslēpt' : 'Publicēt' ?></button></form><?php endif ?>
  </div>
</div>

<div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5 mt-6">
  <?php foreach ($listings as $l): ?>
    <div class="card p-6 flex flex-col <?= $l['status'] !== 'active' ? 'bg-sand-50' : '' ?>">
      <div class="flex items-start justify-between gap-2">
        <span class="w-11 h-11 rounded-xl <?= App\Models\Taxonomy::colorClasses($l['color']) ?> flex items-center justify-center"><?= icon($l['icon'], 'text-[22px]') ?></span>
        <span class="tag <?= $l['status'] === 'active' ? 'tag-sage' : 'tag-sand' ?>"><?= $l['status'] === 'active' ? '● Aktīvs' : 'Apturēts' ?></span>
      </div>
      <h2 class="font-serif text-h4 mt-4"><?= e($l['subject']) ?></h2>
      <p class="text-sm text-muted"><?= e($l['levels'] ?: '—') ?></p>
      <div class="grid grid-cols-3 gap-2 mt-4 text-center">
        <?php foreach ([45, 60, 90] as $d): ?><div class="rounded-lg bg-white border border-sand py-2"><p class="text-[11px] text-muted"><?= $d ?> min</p><p class="font-semibold text-sm"><?= $l["price_$d"] ? money($l["price_$d"]) : '—' ?></p></div><?php endforeach ?>
      </div>
      <p class="text-xs text-muted mt-4 flex items-center gap-1"><?= icon('visibility', 'text-[15px]') ?><?= number_format((int) $l['views_count'], 0, ',', ' ') ?> skatījumi</p>
      <div class="flex gap-2 mt-4 pt-4 border-t border-sand">
        <a href="/panelis/sludinajums/3" class="btn btn-sm btn-ghost bg-white flex-1">Cenas</a>
        <form method="post" action="/panelis/sludinajumi/<?= (int) $l['id'] ?>/statuss" class="flex-1"><?= csrf_field() ?><button class="btn btn-sm btn-soft w-full"><?= $l['status'] === 'active' ? 'Apturēt' : 'Aktivizēt' ?></button></form>
      </div>
    </div>
  <?php endforeach ?>
</div>
<?php if (!$listings): ?><?= $this->partial('empty-state', ['icon' => 'campaign', 'title' => 'Sludinājumu vēl nav', 'text' => 'Pievieno pirmo priekšmetu, ko māci.', 'action' => 'Izveidot sludinājumu', 'actionUrl' => '/panelis/sludinajums']) ?><?php endif ?>
