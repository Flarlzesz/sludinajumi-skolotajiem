<?php /** @var App\Core\View $this */ $this->title = 'Priekšmeti'; $have = array_column($listings, 'subject_id'); ?>
<p class="eyebrow text-sage-dark">Solis 2 no 5</p>
<h1 class="font-serif text-[2rem] md:text-h1 mt-1">Ko tu māci?</h1>
<p class="text-body mt-2">Pievieno priekšmetus (līdz 6) un atzīmē, kādos līmeņos tos māci.</p>
<form method="post" action="/panelis/sludinajums/2" class="mt-8" data-wizard>
  <?= csrf_field() ?>
  <div class="card p-5 flex flex-col sm:flex-row gap-3">
    <select name="subject_id" class="input flex-1">
      <option value="">Izvēlies priekšmetu…</option>
      <?php foreach ($subjects as $s): if (in_array($s['id'], $have)) continue; ?><option value="<?= (int) $s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach ?>
    </select>
    <button name="action" value="add" class="btn btn-primary shrink-0" formnovalidate><?= icon('add', 'text-[18px]') ?>Pievienot</button>
  </div>
  <?= field_error('subjects') ?><?= field_error('levels') ?>
  <div class="space-y-3 mt-4">
    <?php foreach ($listings as $l): ?>
      <div class="card p-5">
        <div class="flex items-center justify-between gap-3">
          <p class="font-serif text-h4 flex items-center gap-2"><span class="w-9 h-9 rounded-xl <?= App\Models\Taxonomy::colorClasses($l['color']) ?> flex items-center justify-center"><?= icon($l['icon'], 'text-[20px]') ?></span><?= e($l['subject']) ?></p>
          <button name="action" value="remove:<?= (int) $l['id'] ?>" class="btn btn-icon btn-sm hover:bg-coral-soft hover:text-coral-ink" formnovalidate aria-label="Noņemt <?= e($l['subject']) ?>" data-confirm-click="Noņemt priekšmetu <?= e($l['subject']) ?>?"><?= icon('delete', 'text-[20px]') ?></button>
        </div>
        <div class="flex flex-wrap gap-2 mt-4">
          <?php foreach ($levels as $lv): ?>
            <label class="cursor-pointer"><input type="checkbox" name="levels[<?= (int) $l['id'] ?>][]" value="<?= (int) $lv['id'] ?>" class="peer sr-only" <?= in_array((int) $lv['id'], $l['level_ids'], true) ? 'checked' : '' ?>><span class="chip h-8 text-[13px] peer-checked:bg-sage peer-checked:text-white peer-checked:border-sage"><?= e($lv['name']) ?></span></label>
          <?php endforeach ?>
        </div>
      </div>
    <?php endforeach ?>
    <?php if (!$listings): ?><p class="card p-8 text-center text-muted border-dashed"><?= icon('school', 'text-[32px] block mx-auto mb-2') ?>Vēl nav pievienots neviens priekšmets.</p><?php endif ?>
  </div>
  <?= $this->partial('../wizard/_nav', ['step' => 2]) ?>
</form>
