<?php /** @var App\Core\View $this */ $this->title = 'Cenas un formāts'; ?>
<p class="eyebrow text-sage-dark">Solis 3 no 5</p>
<h1 class="font-serif text-[2rem] md:text-h1 mt-1">Formāts un cenas</h1>
<p class="text-body mt-2">Skolēni pēc šiem datiem filtrē rezultātus un izvēlas pirmo nodarbību.</p>
<form method="post" action="/panelis/sludinajums/3" class="mt-8 space-y-6" data-wizard>
  <?= csrf_field() ?>
  <section>
    <h2 class="font-semibold mb-3">Mācību formāts <span class="text-muted font-normal text-sm">(vismaz viens)</span></h2><?= field_error('formats') ?>
    <div class="space-y-3">
      <?php foreach ([
          ['teaches_in_person', 'location_on', 'Klātienē (savā vietā)', 'Māci savās telpās, mājas kabinetā vai studijā.'],
          ['teaches_at_student', 'directions_car', 'Pie skolēna mājās', 'Izbraukumi pie skolēna tavā pilsētā.'],
          ['teaches_online', 'videocam', 'Tiešsaistē', 'Zoom, Google Meet, Teams vai interaktīvā tāfele.'],
      ] as [$k, $ic, $t, $d]): ?>
        <label class="card p-5 flex items-start gap-4 cursor-pointer has-[:checked]:ring-2 has-[:checked]:ring-ink/80">
          <span class="w-11 h-11 rounded-full bg-sand-50 flex items-center justify-center shrink-0"><?= icon($ic) ?></span>
          <span class="flex-1"><b class="block"><?= $t ?></b><span class="text-sm text-body"><?= $d ?></span></span>
          <input type="checkbox" name="<?= $k ?>" value="1" class="check mt-1" <?= $p[$k] ? 'checked' : '' ?>>
        </label>
      <?php endforeach ?>
    </div>
    <div class="grid sm:grid-cols-2 gap-4 mt-4">
      <label class="block"><span class="label">Adrese vai rajons <span class="font-normal text-muted">(rādīsim tikai pēc apstiprinātas nodarbības)</span></span><input name="address" value="<?= e($p['address']) ?>" class="input" placeholder="piem., Krišjāņa Barona iela 32, Rīga"></label>
      <label class="block"><span class="label">Izbraukuma rādiuss (km)</span><input type="number" name="travel_radius_km" min="1" max="50" value="<?= e($p['travel_radius_km'] ?? 10) ?>" class="input"></label>
    </div>
  </section>

  <section>
    <h2 class="font-semibold mb-1">Cenas (EUR)</h2>
    <p class="text-sm text-muted mb-3">Vidējā cena Latvijā: 15–25 € par 60 minūtēm.</p>
    <?= field_error('prices') ?>
    <div class="card divide-y divide-sand">
      <?php foreach ($listings as $l): ?>
        <div class="p-5 grid sm:grid-cols-[1fr_repeat(3,110px)] gap-3 items-center">
          <p class="font-semibold"><?= e($l['subject']) ?></p>
          <?php foreach ([45, 60, 90] as $d): ?>
            <label class="block"><span class="text-xs text-muted"><?= $d ?> min<?= $d === 60 ? ' *' : '' ?></span>
              <span class="relative block"><input type="number" step="0.5" min="3" max="300" name="prices[<?= (int) $l['id'] ?>][<?= $d ?>]" value="<?= e($l["price_$d"] !== null ? (float) $l["price_$d"] : '') ?>" class="input h-11 pr-8 <?= $d === 60 ? 'font-semibold' : '' ?>" <?= $d === 60 ? 'required' : '' ?>><span class="absolute right-3 top-1/2 -translate-y-1/2 text-muted text-sm">€</span></span>
            </label>
          <?php endforeach ?>
        </div>
      <?php endforeach ?>
      <?php if (!$listings): ?><p class="p-5 text-sm text-muted">Vispirms <a href="/panelis/sludinajums/2" class="link">pievieno priekšmetu</a>.</p><?php endif ?>
    </div>
  </section>

  <section class="card p-5 space-y-4">
    <h2 class="font-semibold">Īpašie piedāvājumi</h2>
    <label class="flex items-start gap-3 cursor-pointer"><input type="checkbox" name="offers_trial" value="1" class="check mt-0.5" <?= $p['offers_trial'] ? 'checked' : '' ?>><span><b class="text-sm">Piedāvāju bezmaksas izmēģinājuma nodarbību (30 min)</b> <span class="tag tag-coral ml-1">Iesakām</span><span class="block text-sm text-body">Lielisks veids, kā iepazīties un samazināt skolēna šaubas.</span></span></label>
    <label class="flex items-center justify-between gap-3 rounded-xl bg-sand-50 p-4"><span class="text-sm"><b>Paku atlaide</b><span class="block text-muted text-xs">Piesakoties 10 nodarbībām uzreiz</span></span><span class="relative w-28"><input type="number" name="package_discount" min="0" max="50" value="<?= (int) $p['package_discount'] ?>" class="input h-10 pr-8 text-right"><span class="absolute right-3 top-1/2 -translate-y-1/2 text-muted text-sm">%</span></span></label>
  </section>
  <?= $this->partial('../wizard/_nav', ['step' => 3]) ?>
</form>
