<?php
/** @var App\Core\View $this */
use App\Models\Tutor;

$this->title = $title . ($paginator->clampedPage() > 1 ? ' — ' . $paginator->clampedPage() . '. lapa' : '');
$this->description = $title . ': ' . plural($total, 'skolotāju', 'skolotājs', 'skolotāji') . ' ar cenām, atsauksmēm un brīvajiem laikiem. Klātienē vai tiešsaistē.';
$this->script('filters');
if ($mapView) {
    $this->styles[] = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
    $this->script('map-view');
}
$f = $filters;
$q = App\Core\Request::current();
$selFormats = $q->arr('formats');
$priceMin = $f['price_min'] ?? 5;
$priceMax = $f['price_max'] ?? 60;
$activeCount = count($active);
?>
<div class="bg-white border-b border-sand">
  <div class="container py-5">
    <?= $this->partial('search-pill', compact('subjects', 'levels', 'cities', 'values') + ['compact' => true]) ?>
  </div>
</div>

<div class="container pt-6 pb-16">
  <nav class="text-[13px] text-muted flex items-center gap-1.5 flex-wrap" aria-label="Navigācijas ceļš">
    <a href="/" class="hover:text-ink">Sākums</a><?= icon('chevron_right', 'text-[16px]') ?>
    <?php if ($subject): ?>
      <a href="/skolotaji" class="hover:text-ink">Skolotāji</a><?= icon('chevron_right', 'text-[16px]') ?>
      <?php if ($city || $online): ?>
        <a href="/skolotaji/<?= e($subject['slug']) ?>" class="hover:text-ink"><?= e($subject['name']) ?></a><?= icon('chevron_right', 'text-[16px]') ?>
        <span class="text-ink font-medium"><?= e($city['name'] ?? 'Tiešsaistē') ?></span>
      <?php else: ?>
        <span class="text-ink font-medium"><?= e($subject['name']) ?></span>
      <?php endif ?>
    <?php else: ?>
      <span class="text-ink font-medium">Skolotāji</span>
    <?php endif ?>
  </nav>

  <div class="flex flex-col md:flex-row md:items-end justify-between gap-2 mt-4">
    <h1 class="font-serif text-[2rem] md:text-h1 leading-tight" data-results-title><?= e($title) ?></h1>
    <p class="text-sm text-muted md:mb-2"><span data-results-count><?= plural($total, 'skolotāju', 'skolotājs', 'skolotāji') ?></span> atrasti</p>
  </div>

  <!-- Aktīvie filtri + kārtošana -->
  <div class="flex flex-wrap items-center justify-between gap-3 mt-6 pb-5 border-b border-sand">
    <div class="flex flex-wrap items-center gap-2 min-h-[36px]" data-active-chips><?= $this->partial('../search/_chips', compact('active')) ?></div>
    <div class="flex items-center gap-2 ml-auto">
      <button type="button" class="lg:hidden btn btn-sm btn-ghost bg-white" data-filters-open>
        <?= icon('tune', 'text-[18px]') ?>Filtri<?php if ($activeCount): ?><span class="ml-0.5 w-5 h-5 rounded-full bg-ink text-white text-[11px] inline-flex items-center justify-center"><?= $activeCount ?></span><?php endif ?>
      </button>
      <label class="flex items-center gap-2 text-sm">
        <span class="text-muted hidden sm:inline">Kārtot:</span>
        <select class="input h-9 py-0 pl-3 text-sm w-auto rounded-full" data-sort>
          <?php foreach (Tutor::SORTS as $k => $label): ?>
            <option value="<?= $k ?>" <?= $sort === $k ? 'selected' : '' ?>><?= $label ?></option>
          <?php endforeach ?>
        </select>
      </label>
      <div class="hidden sm:flex items-center bg-sand-100 rounded-full p-1" role="group" aria-label="Skats">
        <a href="<?= e(query_url(['skats' => null])) ?>" class="h-7 px-3 rounded-full text-[13px] font-medium inline-flex items-center gap-1 <?= !$mapView ? 'bg-white shadow-card' : 'text-muted hover:text-ink' ?>"><?= icon('view_agenda', 'text-[16px]') ?>Saraksts</a>
        <a href="<?= e(query_url(['skats' => 'karte'])) ?>" class="h-7 px-3 rounded-full text-[13px] font-medium inline-flex items-center gap-1 <?= $mapView ? 'bg-white shadow-card' : 'text-muted hover:text-ink' ?>"><?= icon('map', 'text-[16px]') ?>Karte</a>
      </div>
    </div>
  </div>

  <div class="grid lg:grid-cols-[280px_1fr] gap-8 mt-6">
    <!-- FILTRI -->
    <div class="hidden lg:block fixed inset-0 z-50 lg:static lg:z-auto" data-filters-panel>
      <div class="absolute inset-0 bg-ink/35 backdrop-blur-sm lg:hidden" data-filters-close></div>
      <form id="filters" action="/skolotaji" method="get" class="absolute inset-x-0 bottom-0 max-h-[88vh] overflow-y-auto rounded-t-[28px] bg-white p-6 lg:static lg:max-h-none lg:overflow-visible lg:rounded-card lg:border lg:border-sand lg:shadow-card lg:sticky lg:top-24" data-filters-form>
        <div class="flex items-center justify-between mb-5">
          <h2 class="font-sans font-semibold text-base flex items-center gap-2"><?= icon('tune', 'text-[20px]') ?>Filtri</h2>
          <button type="button" class="lg:hidden btn btn-icon btn-sm hover:bg-sand-100" data-filters-close aria-label="Aizvērt"><?= icon('close') ?></button>
        </div>

        <?php if ($subject): ?><input type="hidden" name="prieksmets" value="<?= e($subject['slug']) ?>"><?php endif ?>
        <?php if ($city || $online): ?><input type="hidden" name="vieta" value="<?= e($city['slug'] ?? 'tiessaiste') ?>"><?php endif ?>
        <?php if ($f['q']): ?><input type="hidden" name="q" value="<?= e($f['q']) ?>"><?php endif ?>
        <input type="hidden" name="kartot" value="<?= e($sort) ?>" data-sort-input>
        <?php if ($mapView): ?><input type="hidden" name="skats" value="karte"><?php endif ?>

        <fieldset class="pb-5 border-b border-sand">
          <legend class="text-sm font-semibold mb-3">Nodarbības veids</legend>
          <?php foreach (['tiessaiste' => 'Tiešsaistē', 'klatiene' => 'Klātienē pie skolotāja', 'majas' => 'Pie skolēna mājās'] as $k => $label): ?>
            <label class="flex items-center gap-3 py-1.5 text-sm cursor-pointer">
              <input type="checkbox" name="formats[]" value="<?= $k ?>" class="check" <?= in_array($k, $selFormats, true) ? 'checked' : '' ?>><?= $label ?>
            </label>
          <?php endforeach ?>
        </fieldset>

        <fieldset class="py-5 border-b border-sand">
          <legend class="text-sm font-semibold mb-3">Līmenis</legend>
          <div class="flex flex-wrap gap-2">
            <label class="cursor-pointer"><input type="radio" name="limenis" value="" class="peer sr-only" <?= !$level ? 'checked' : '' ?>><span class="chip h-8 text-[13px] peer-checked:bg-ink peer-checked:text-white peer-checked:border-ink peer-focus-visible:ring-2 peer-focus-visible:ring-ink/30">Visi</span></label>
            <?php foreach ($levels as $l): ?>
              <label class="cursor-pointer"><input type="radio" name="limenis" value="<?= e($l['slug']) ?>" class="peer sr-only" <?= ($level['slug'] ?? '') === $l['slug'] ? 'checked' : '' ?>><span class="chip h-8 text-[13px] peer-checked:bg-ink peer-checked:text-white peer-checked:border-ink peer-focus-visible:ring-2 peer-focus-visible:ring-ink/30"><?= e($l['name']) ?></span></label>
            <?php endforeach ?>
          </div>
        </fieldset>

        <fieldset class="py-5 border-b border-sand" data-price-range>
          <legend class="flex items-center justify-between w-full text-sm font-semibold mb-4">Cena par stundu <span class="text-coral-dark font-semibold" data-price-label><?= $priceMin ?> € – <?= $priceMax >= 60 ? '60+ €' : $priceMax . ' €' ?></span></legend>
          <div class="relative h-5 mx-1">
            <div class="absolute top-2 inset-x-0 h-1 rounded-full bg-sand"></div>
            <div class="absolute top-2 h-1 rounded-full bg-ink" data-price-track></div>
            <input type="range" min="5" max="60" step="1" name="cena_no" value="<?= $priceMin ?>" class="range top-0.5" aria-label="Minimālā cena" data-price-min>
            <input type="range" min="5" max="60" step="1" name="cena_lidz" value="<?= $priceMax ?>" class="range top-0.5" aria-label="Maksimālā cena" data-price-max>
          </div>
          <div class="flex justify-between text-xs text-muted mt-2"><span>5 €</span><span>30 €</span><span>60+ €</span></div>
        </fieldset>

        <fieldset class="py-5 border-b border-sand">
          <legend class="text-sm font-semibold mb-3">Minimālais vērtējums</legend>
          <div class="grid grid-cols-3 gap-2">
            <?php foreach (['4.5' => '4,5+', '4' => '4,0+', '' => 'Jebkurš'] as $k => $label): $checked = ((string) ($f['rating'] ?? '') === (string) $k) || ($k === '' && !$f['rating']); ?>
              <label class="cursor-pointer"><input type="radio" name="vertejums" value="<?= $k ?>" class="peer sr-only" <?= $checked ? 'checked' : '' ?>><span class="chip w-full justify-center h-9 text-[13px] peer-checked:bg-ink peer-checked:text-white peer-checked:border-ink"><?= $k !== '' ? icon('star', 'text-[15px] text-mustard', true) : '' ?><?= $label ?></span></label>
            <?php endforeach ?>
          </div>
        </fieldset>

        <fieldset class="py-5 border-b border-sand">
          <legend class="text-sm font-semibold mb-3">Pieejamība</legend>
          <div class="grid grid-cols-7 gap-1">
            <?php foreach (LV_DAYS_SHORT as $n => $d): ?>
              <label class="cursor-pointer" title="<?= e(LV_DAYS[$n]) ?>"><input type="checkbox" name="dienas[]" value="<?= $n ?>" class="peer sr-only" <?= in_array($n, $f['days'], true) ? 'checked' : '' ?>><span class="h-9 rounded-lg border border-sand text-[12px] font-semibold flex items-center justify-center transition peer-checked:bg-sage peer-checked:text-white peer-checked:border-sage hover:border-ink/30"><?= $d ?></span></label>
            <?php endforeach ?>
          </div>
          <div class="grid grid-cols-3 gap-1 mt-2">
            <?php foreach (Tutor::TIME_BLOCKS as $k => [$label, $from, $to]): ?>
              <label class="cursor-pointer"><input type="checkbox" name="laiks[]" value="<?= $k ?>" class="peer sr-only" <?= in_array($k, $f['times'], true) ? 'checked' : '' ?>><span class="h-12 rounded-lg border border-sand text-[12px] flex flex-col items-center justify-center leading-tight transition peer-checked:bg-sage peer-checked:text-white peer-checked:border-sage hover:border-ink/30"><b class="font-semibold"><?= $label ?></b><span class="opacity-70"><?= substr($from, 0, 2) ?>–<?= substr($to, 0, 2) ?></span></span></label>
            <?php endforeach ?>
          </div>
        </fieldset>

        <fieldset class="py-5 border-b border-sand">
          <legend class="text-sm font-semibold mb-3">Mācību valoda</legend>
          <?php foreach (['lv', 'en', 'ru'] as $l): ?>
            <label class="flex items-center gap-3 py-1.5 text-sm cursor-pointer"><input type="checkbox" name="valoda[]" value="<?= $l ?>" class="check" <?= in_array($l, $f['languages'], true) ? 'checked' : '' ?>><?= LANGUAGES[$l] ?></label>
          <?php endforeach ?>
        </fieldset>

        <div class="pt-5 space-y-3">
          <label class="flex items-center justify-between gap-3 text-sm cursor-pointer"><span class="flex items-center gap-2"><?= icon('verified', 'text-sage text-[18px]', true) ?>Tikai pārbaudīti</span><input type="checkbox" name="parbauditi" value="1" class="check" <?= $f['verified'] ? 'checked' : '' ?>></label>
          <label class="flex items-center justify-between gap-3 text-sm cursor-pointer"><span class="flex items-center gap-2"><?= icon('redeem', 'text-coral text-[18px]') ?>Bezmaksas izmēģinājums</span><input type="checkbox" name="izmeginajums" value="1" class="check" <?= $f['trial'] ? 'checked' : '' ?>></label>
        </div>

        <div class="sticky bottom-0 -mx-6 px-6 pt-4 pb-1 mt-4 bg-white lg:hidden">
          <button type="submit" class="btn btn-primary w-full" data-filters-apply>Rādīt <span data-results-count-btn><?= plural($total, 'rezultātu', 'rezultātu', 'rezultātus') ?></span></button>
        </div>
        <noscript><button type="submit" class="btn btn-primary w-full mt-5 hidden lg:flex">Atlasīt</button></noscript>
      </form>
    </div>

    <!-- REZULTĀTI -->
    <section class="min-w-0" aria-live="polite" aria-busy="false" data-results-wrap>
      <?php if ($mapView): ?>
        <div class="card overflow-hidden mb-5">
          <div id="map" class="h-[420px] md:h-[520px] bg-sand-50" data-markers='<?= e(json_encode($markers, JSON_UNESCAPED_UNICODE)) ?>'></div>
        </div>
      <?php endif ?>
      <div data-results><?= $this->partial('../search/_results', get_defined_vars()) ?></div>
    </section>
  </div>
</div>
