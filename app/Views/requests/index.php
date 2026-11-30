<?php
/** @var App\Core\View $this */
use App\Models\StudentRequest;

$this->title = 'Skolēnu pieprasījumi';
$this->description = 'Skolēni un vecāki meklē privātskolotājus. Atsaucies un piedāvā savas nodarbības.';
$selectBase = 'input h-10 rounded-full text-sm w-auto pr-9 pl-4';
?>
<section class="container pt-10 pb-16">
  <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
    <div>
      <p class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[.14em] text-sage-dark"><span class="w-2 h-2 rounded-full bg-sage animate-pulse-soft"></span>Aktīvie pieprasījumi</p>
      <h1 class="font-serif text-[2.4rem] md:text-display mt-2">Skolēnu pieprasījumi</h1>
      <p class="text-body text-lg mt-2">Skolēni un vecāki meklē skolotājus — atsaucies un piedāvā savas nodarbības.</p>
    </div>
    <a href="/pieprasijumi/jauns" class="btn btn-accent btn-lg shrink-0"><?= icon('add', 'text-[20px]') ?>Publicēt pieprasījumu</a>
  </div>

  <div class="flex flex-wrap gap-6 mt-8 text-sm">
    <span class="flex items-center gap-2"><span class="w-9 h-9 rounded-full bg-white border border-sand flex items-center justify-center"><?= icon('assignment', 'text-[18px]') ?></span><b class="text-base"><?= (int) $stats['open'] ?></b> aktīvi pieprasījumi</span>
    <?php if ($stats['avg_budget']): ?><span class="flex items-center gap-2"><span class="w-9 h-9 rounded-full bg-white border border-sand flex items-center justify-center"><?= icon('euro', 'text-[18px]') ?></span><b class="text-base"><?= money($stats['avg_budget']) ?> / st.</b> vidējais budžets</span><?php endif ?>
  </div>

  <form method="get" class="card p-3 mt-8 flex flex-wrap items-center gap-2" data-autosubmit>
    <span class="flex items-center gap-1.5 px-2 text-sm font-semibold"><?= icon('tune', 'text-[18px]') ?>Filtri</span>
    <select name="prieksmets" class="<?= $selectBase ?>"><option value="">Visi priekšmeti</option><?php foreach ($subjects as $s): ?><option value="<?= e($s['slug']) ?>" <?= $sel['prieksmets'] === $s['slug'] ? 'selected' : '' ?>><?= e($s['name']) ?></option><?php endforeach ?></select>
    <select name="limenis" class="<?= $selectBase ?>"><option value="">Visi līmeņi</option><?php foreach ($levels as $l): ?><option value="<?= e($l['slug']) ?>" <?= $sel['limenis'] === $l['slug'] ? 'selected' : '' ?>><?= e($l['name']) ?></option><?php endforeach ?></select>
    <select name="pilseta" class="<?= $selectBase ?>"><option value="">Visas pilsētas</option><?php foreach ($cities as $c): ?><option value="<?= e($c['slug']) ?>" <?= $sel['pilseta'] === $c['slug'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach ?></select>
    <select name="formats" class="<?= $selectBase ?>"><option value="">Jebkurš formāts</option><?php foreach (StudentRequest::FORMATS as $k => $label): if ($k === 'any') continue; ?><option value="<?= $k ?>" <?= $sel['formats'] === $k ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach ?></select>
    <select name="budzets" class="<?= $selectBase ?>"><option value="">Jebkurš budžets</option><?php foreach ([15, 20, 25, 30] as $b): ?><option value="<?= $b ?>" <?= (string) $sel['budzets'] === (string) $b ? 'selected' : '' ?>>no <?= $b ?> € / st.</option><?php endforeach ?></select>
    <noscript><button class="btn btn-sm btn-primary">Atlasīt</button></noscript>
    <?php if (array_filter($sel)): ?><a href="/pieprasijumi" class="text-sm text-coral-dark font-medium ml-auto px-3">Notīrīt</a><?php endif ?>
  </form>

  <div class="mt-8">
    <?php if (!$items): ?>
      <?= $this->partial('empty-state', ['icon' => 'inbox', 'title' => 'Pieprasījumu nav', 'text' => 'Ar šiem filtriem aktīvu pieprasījumu nav. Pamēģini citus filtrus.']) ?>
    <?php else: ?>
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach ($items as $r): ?><?= $this->partial('request-card', ['r' => $r, 'offered' => $offered]) ?><?php endforeach ?>
      </div>
      <?= $this->partial('pagination', ['p' => $paginator]) ?>
    <?php endif ?>
  </div>

  <div class="mt-12 rounded-card bg-sand-100 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <p class="font-serif text-xl">Esi skolotājs? Atbildi skolēnam tieši un saskaņo grafiku bez starpniekiem.</p>
    <a href="/skolotajiem" class="btn btn-primary shrink-0">Kā tas strādā skolotājiem</a>
  </div>
</section>
