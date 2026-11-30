<?php /** @var App\Core\View $this */ $this->title = 'Apraksts'; $edu = old('edu') ?: $education; $edu = array_values($edu); while (count($edu) < 3) { $edu[] = []; } ?>
<p class="eyebrow text-sage-dark">Solis 5 no 5</p>
<h1 class="font-serif text-[2rem] md:text-h1 mt-1">Pēdējais solis — tavs stāsts</h1>
<p class="text-body mt-2">Apraksts un izglītība palīdz skolēnam izlemt. Raksti tā, kā runātu pirmajā tikšanās reizē.</p>
<form method="post" action="/panelis/sludinajums/5" class="mt-8 space-y-6" data-wizard>
  <?= csrf_field() ?>
  <?= field_error('avatar') ?>
  <div class="card p-6 space-y-5">
    <label class="block"><span class="label flex justify-between">Par mani <span class="font-normal text-muted text-xs" data-counter="bio"></span></span>
      <textarea name="bio" rows="8" maxlength="3000" class="input <?= error('bio') ? 'input-error' : '' ?>" placeholder="Kas tu esi, kā notiek tavas nodarbības, kādi ir tavu skolēnu rezultāti…" data-count="bio"><?= e(old('bio', $p['bio'])) ?></textarea><?= field_error('bio') ?>
    </label>
    <label class="block"><span class="label">Iepazīšanās video <span class="font-normal text-muted">(YouTube vai Vimeo saite, nav obligāti)</span></span>
      <input type="url" name="video_url" value="<?= e(old('video_url', $p['video_url'])) ?>" class="input <?= error('video_url') ? 'input-error' : '' ?>" placeholder="https://youtu.be/…"><?= field_error('video_url') ?>
    </label>
  </div>
  <div class="card p-6">
    <h2 class="font-semibold">Izglītība un pieredze</h2>
    <div class="space-y-4 mt-4">
      <?php foreach ($edu as $i => $e): ?>
        <div class="grid sm:grid-cols-[1.2fr_1.2fr_90px_90px] gap-2">
          <input name="edu[<?= $i ?>][title]" value="<?= e($e['title'] ?? '') ?>" class="input h-11 text-sm" placeholder="Grāds / amats">
          <input name="edu[<?= $i ?>][institution]" value="<?= e($e['institution'] ?? '') ?>" class="input h-11 text-sm" placeholder="Iestāde">
          <input type="number" name="edu[<?= $i ?>][from]" value="<?= e($e['year_from'] ?? $e['from'] ?? '') ?>" class="input h-11 text-sm" placeholder="No">
          <input type="number" name="edu[<?= $i ?>][to]" value="<?= e($e['year_to'] ?? $e['to'] ?? '') ?>" class="input h-11 text-sm" placeholder="Līdz">
        </div>
      <?php endforeach ?>
    </div>
    <p class="text-xs text-muted mt-3">Atstāj „Līdz” tukšu, ja joprojām tur mācies vai strādā.</p>
  </div>
  <?= $this->partial('../wizard/_nav', ['step' => 5]) ?>
</form>
