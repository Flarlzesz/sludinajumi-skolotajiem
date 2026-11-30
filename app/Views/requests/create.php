<?php
/** @var App\Core\View $this */
use App\Models\StudentRequest;

$this->title = 'Publicēt pieprasījumu';
$this->noindex = true;
?>
<section class="container max-w-3xl pt-8 pb-16">
  <a href="/pieprasijumi" class="inline-flex items-center gap-1 text-sm text-muted hover:text-ink"><?= icon('arrow_back', 'text-[18px]') ?>Atpakaļ</a>
  <h1 class="font-serif text-h1 mt-4">Publicēt pieprasījumu</h1>
  <p class="text-body mt-2">Apraksti, ko vēlies apgūt — piemēroti skolotāji tev uzrakstīs paši.</p>

  <form method="post" action="/pieprasijumi" class="card p-6 sm:p-8 mt-8 space-y-6">
    <?= csrf_field() ?>
    <div class="grid sm:grid-cols-2 gap-5">
      <label class="block"><span class="label">Priekšmets *</span>
        <select name="subject_id" class="input <?= error('subject_id') ? 'input-error' : '' ?>" required>
          <option value="">Izvēlies…</option>
          <?php foreach ($subjects as $s): ?><option value="<?= (int) $s['id'] ?>" <?= (string) old('subject_id') === (string) $s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option><?php endforeach ?>
        </select><?= field_error('subject_id') ?>
      </label>
      <label class="block"><span class="label">Līmenis</span>
        <select name="level_id" class="input"><option value="">Nav svarīgi</option><?php foreach ($levels as $l): ?><option value="<?= (int) $l['id'] ?>" <?= (string) old('level_id') === (string) $l['id'] ? 'selected' : '' ?>><?= e($l['name']) ?></option><?php endforeach ?></select>
      </label>
    </div>
    <label class="block"><span class="label">Virsraksts *</span>
      <input name="title" value="<?= e(old('title')) ?>" required minlength="10" maxlength="120" class="input <?= error('title') ? 'input-error' : '' ?>" placeholder="piem., Sagatavošanās 9. klases matemātikas eksāmenam"><?= field_error('title') ?>
    </label>
    <label class="block"><span class="label">Apraksts *</span>
      <textarea name="body" rows="5" required minlength="20" maxlength="2000" class="input <?= error('body') ? 'input-error' : '' ?>" placeholder="Kas sagādā grūtības, kāds ir mērķis, līdz kuram datumam…"><?= e(old('body')) ?></textarea><?= field_error('body') ?>
    </label>
    <div class="grid sm:grid-cols-2 gap-5">
      <label class="block"><span class="label">Formāts *</span>
        <select name="format" class="input"><?php foreach (StudentRequest::FORMATS as $k => $label): ?><option value="<?= $k ?>" <?= old('format', 'any') === $k ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach ?></select>
      </label>
      <label class="block"><span class="label">Pilsēta</span>
        <select name="city_id" class="input"><option value="">—</option><?php foreach ($cities as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (string) old('city_id') === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach ?></select>
      </label>
      <label class="block"><span class="label">Biežums</span><input name="frequency" value="<?= e(old('frequency')) ?>" maxlength="40" class="input" placeholder="piem., 2× nedēļā"></label>
      <label class="block"><span class="label">Vēlamais laiks</span><input name="preferred_time" value="<?= e(old('preferred_time')) ?>" maxlength="60" class="input" placeholder="piem., darba dienu vakaros"></label>
      <label class="block"><span class="label">Budžets (€ / stundā)</span><input type="number" name="budget_max" value="<?= e(old('budget_max')) ?>" min="5" max="200" class="input <?= error('budget_max') ? 'input-error' : '' ?>" placeholder="piem., 20"><?= field_error('budget_max') ?></label>
    </div>
    <div class="flex items-center justify-between gap-4 pt-2">
      <p class="text-xs text-muted">Tavs vārds tiks rādīts saīsināti, kontaktinformācija netiek publicēta.</p>
      <button class="btn btn-accent btn-lg shrink-0">Publicēt</button>
    </div>
  </form>
</section>
