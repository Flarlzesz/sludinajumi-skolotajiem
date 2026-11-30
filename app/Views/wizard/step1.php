<?php /** @var App\Core\View $this */ $this->title = 'Pamatinformācija'; ?>
<p class="eyebrow text-sage-dark">Solis 1 no 5</p>
<h1 class="font-serif text-[2rem] md:text-h1 mt-1">Pastāsti par sevi</h1>
<p class="text-body mt-2">Šī informācija būs redzama tava profila augšā un meklēšanas rezultātos.</p>
<form method="post" action="/panelis/sludinajums/1" enctype="multipart/form-data" class="mt-8" data-wizard>
  <?= csrf_field() ?>
  <div class="card p-6 space-y-6">
    <div class="flex items-center gap-5">
      <span class="w-24 h-24 rounded-2xl overflow-hidden bg-sand-100 shrink-0" data-avatar-preview><?= $this->partial('tutor-photo', ['t' => ['avatar' => $user['avatar'], 'name' => $user['name']]]) ?></span>
      <div>
        <label class="btn btn-sm btn-ghost bg-white cursor-pointer"><?= icon('photo_camera', 'text-[18px]') ?><?= $user['avatar'] ? 'Mainīt foto' : 'Augšupielādēt foto' ?><input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="sr-only" data-avatar-input></label>
        <p class="text-xs text-muted mt-2">Kvadrātveida, labs apgaismojums, smaids. JPG/PNG līdz 5 MB.</p>
        <?= field_error('avatar') ?>
      </div>
    </div>
    <label class="block"><span class="label">Vārds un uzvārds</span>
      <input name="name" value="<?= e(old('name', $user['name'])) ?>" required class="input <?= error('name') ? 'input-error' : '' ?>" data-bind="name"><?= field_error('name') ?></label>
    <label class="block"><span class="label">Virsraksts <span class="font-normal text-muted">— viens teikums par to, kā tu palīdzi</span></span>
      <input name="headline" value="<?= e(old('headline', $p['headline'])) ?>" maxlength="120" class="input <?= error('headline') ? 'input-error' : '' ?>" placeholder="piem., Sagatavoju matemātikas CE — skaidri un bez stresa" data-bind="headline">
      <?= field_error('headline') ?></label>
    <div class="grid sm:grid-cols-2 gap-5">
      <label class="block"><span class="label">Pilsēta</span>
        <select name="city_id" class="input <?= error('city_id') ? 'input-error' : '' ?>"><option value="">Izvēlies…</option><?php foreach ($cities as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) old('city_id', $user['city_id']) === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach ?></select><?= field_error('city_id') ?></label>
      <label class="block"><span class="label">Rajons <span class="font-normal text-muted">(nav obligāti)</span></span><input name="area_label" value="<?= e(old('area_label', $p['area_label'])) ?>" maxlength="60" class="input" placeholder="piem., Centrs, Teika"></label>
      <label class="block"><span class="label">Pieredze (gadi)</span><input type="number" name="experience_years" min="0" max="60" value="<?= e(old('experience_years', $p['experience_years'])) ?>" class="input"></label>
    </div>
    <fieldset><legend class="label">Mācību valodas</legend>
      <div class="flex flex-wrap gap-2">
        <?php foreach (LANGUAGES as $k => $label): ?>
          <label class="cursor-pointer"><input type="checkbox" name="languages[]" value="<?= $k ?>" class="peer sr-only" <?= in_array($k, $p['languages'], true) ? 'checked' : '' ?>><span class="chip peer-checked:bg-ink peer-checked:text-white peer-checked:border-ink"><?= $label ?></span></label>
        <?php endforeach ?>
      </div>
    </fieldset>
  </div>
  <?= $this->partial('../wizard/_nav', ['step' => 1]) ?>
</form>
