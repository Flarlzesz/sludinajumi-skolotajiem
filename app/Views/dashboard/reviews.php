<?php /** @var App\Core\View $this */ $this->title = 'Atsauksmes'; $total = (int) $profile['reviews_count']; ?>
<h1 class="font-serif text-[2rem] md:text-h1">Atsauksmes</h1>
<p class="text-body mt-1">Atbildi uz atsauksmēm — skolēni to novērtē.</p>
<div class="grid lg:grid-cols-[300px_1fr] gap-6 mt-8 items-start">
  <div class="card p-6 text-center lg:sticky lg:top-24">
    <p class="font-serif text-6xl font-semibold"><?= $total ? rating($profile['avg_rating']) : '—' ?></p>
    <p class="flex justify-center text-mustard mt-1"><?= str_repeat(icon('star', 'text-[20px]', true), (int) round((float) $profile['avg_rating'])) ?></p>
    <p class="text-sm text-muted mt-1"><?= plural($total, 'atsauksmju', 'atsauksme', 'atsauksmes') ?></p>
    <div class="space-y-1.5 mt-5">
      <?php foreach ($distribution as $s => $n): ?><div class="flex items-center gap-2 text-xs"><span class="w-3"><?= $s ?></span><span class="flex-1 h-2 rounded-full bg-sand-100 overflow-hidden"><span class="block h-full bg-mustard" style="width:<?= $total ? round($n / $total * 100) : 0 ?>%"></span></span><span class="w-6 text-right text-muted"><?= $n ?></span></div><?php endforeach ?>
    </div>
  </div>
  <div class="card px-6 py-2">
    <?php foreach ($reviews as $r): ?>
      <div>
        <?= $this->partial('review', ['r' => $r, 't' => $t]) ?>
        <?php if (!$r['tutor_reply']): ?>
          <details class="-mt-3 mb-5 ml-[52px]"><summary class="text-sm text-coral-dark cursor-pointer list-none inline-flex items-center gap-1"><?= icon('reply', 'text-[16px]') ?>Atbildēt</summary>
            <form method="post" action="/panelis/atsauksmes/<?= (int) $r['id'] ?>/atbildet" class="mt-2 flex gap-2"><?= csrf_field() ?><input name="reply" required maxlength="1000" class="input h-10 text-sm" placeholder="Paldies par atsauksmi…"><button class="btn btn-sm btn-primary">Sūtīt</button></form>
          </details>
        <?php endif ?>
      </div>
    <?php endforeach ?>
    <?php if (!$reviews): ?><p class="py-8 text-center text-muted">Atsauksmju vēl nav.</p><?php endif ?>
  </div>
</div>
