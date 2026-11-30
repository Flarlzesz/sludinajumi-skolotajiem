<?php
/** Lielais meklēšanas lauks. @var array $subjects @var array $levels @var array $cities @var array $values @var bool $compact */
$values ??= [];
$compact ??= false;
$id = $compact ? 'sc' : 'sh';
?>
<form action="/skolotaji" method="get" role="search" class="bg-white rounded-[28px] md:rounded-full p-2 <?= $compact ? 'shadow-card border border-sand' : 'shadow-pop' ?> flex flex-col md:flex-row md:items-center gap-1 md:gap-0" data-search-form>
  <label class="flex-[1.3] flex items-center gap-3 px-4 py-2 md:py-1.5 rounded-full hover:bg-sand-50 focus-within:bg-sand-50 transition cursor-text">
    <?= icon('menu_book', 'text-muted text-[22px]') ?>
    <span class="flex flex-col min-w-0 w-full">
      <span class="text-[11px] font-semibold uppercase tracking-wider text-muted">Ko vēlies mācīties?</span>
      <input type="text" name="prieksmets" list="<?= $id ?>-subjects" value="<?= e($values['prieksmets'] ?? '') ?>" placeholder="piem., Matemātika" autocomplete="off"
             class="bg-transparent text-[15px] text-ink placeholder:text-muted/80 focus:outline-none w-full truncate p-0 border-0 focus:ring-0">
    </span>
  </label>
  <span class="hidden md:block w-px h-9 bg-sand"></span>
  <label class="flex-1 flex items-center gap-3 px-4 py-2 md:py-1.5 rounded-full hover:bg-sand-50 focus-within:bg-sand-50 transition cursor-pointer">
    <?= icon('school', 'text-muted text-[22px]') ?>
    <span class="flex flex-col min-w-0 w-full">
      <span class="text-[11px] font-semibold uppercase tracking-wider text-muted">Līmenis</span>
      <select name="limenis" class="bg-transparent text-[15px] text-ink focus:outline-none w-full p-0 border-0 focus:ring-0 appearance-none cursor-pointer">
        <option value="">Visi līmeņi</option>
        <?php foreach ($levels as $l): ?>
          <option value="<?= e($l['slug']) ?>" <?= ($values['limenis'] ?? '') === $l['slug'] ? 'selected' : '' ?>><?= e($l['name']) ?></option>
        <?php endforeach ?>
      </select>
    </span>
  </label>
  <span class="hidden md:block w-px h-9 bg-sand"></span>
  <label class="flex-1 flex items-center gap-3 px-4 py-2 md:py-1.5 rounded-full hover:bg-sand-50 focus-within:bg-sand-50 transition cursor-text">
    <?= icon('location_on', 'text-muted text-[22px]') ?>
    <span class="flex flex-col min-w-0 w-full">
      <span class="text-[11px] font-semibold uppercase tracking-wider text-muted">Kur?</span>
      <input type="text" name="vieta" list="<?= $id ?>-cities" value="<?= e($values['vieta'] ?? '') ?>" placeholder="Pilsēta vai Tiešsaistē" autocomplete="off"
             class="bg-transparent text-[15px] text-ink placeholder:text-muted/80 focus:outline-none w-full truncate p-0 border-0 focus:ring-0">
    </span>
  </label>
  <button type="submit" class="btn btn-accent h-12 md:h-14 md:w-14 md:px-0 shrink-0 md:ml-1 group" aria-label="Meklēt">
    <?= icon('search', 'text-[24px] transition-transform group-hover:scale-110') ?><span class="md:hidden">Meklēt</span>
  </button>
  <datalist id="<?= $id ?>-subjects"><?php foreach ($subjects as $s): ?><option value="<?= e($s['name']) ?>"><?php endforeach ?></datalist>
  <datalist id="<?= $id ?>-cities"><option value="Tiešsaistē"><?php foreach ($cities as $c): ?><option value="<?= e($c['name']) ?>"><?php endforeach ?></datalist>
</form>
