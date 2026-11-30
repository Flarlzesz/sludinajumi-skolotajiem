<?php
/** @var App\Core\View $this */
use App\Controllers\Dashboard\ListingWizardController as W;
use App\Models\Taxonomy;

$this->noindex = true;
$this->script('wizard');
$step = $this->data['step'];
$p = $this->data['p'];
$user = $this->data['user'];
$listings = $this->data['listings'];
$c = $this->data['completeness'];
$city = Taxonomy::cityById((int) $user['city_id']);
$minPrice = $listings ? min(array_column($listings, 'price_60')) : null;
?>
<!DOCTYPE html>
<html lang="lv">
<head><?= $this->partial('head') ?></head>
<body class="min-h-screen bg-cream">
<?= $this->partial('flash') ?>
<header class="sticky top-0 z-30 bg-white border-b border-sand">
  <div class="container flex items-center justify-between gap-4 h-16">
    <a href="/panelis" class="flex items-center gap-3 min-w-0">
      <img src="/assets/img/logo-mark.svg" alt="" class="w-9 h-9 shrink-0">
      <span class="min-w-0"><span class="block font-serif text-lg font-semibold leading-tight">Sludinājuma izveide</span><span class="block text-xs text-muted truncate">Solis <?= $step ?> no 5 · <?= W::STEPS[$step] ?></span></span>
    </a>
    <div class="flex items-center gap-2">
      <span class="hidden sm:inline text-xs text-muted" data-save-status></span>
      <a href="/panelis" class="btn btn-sm hover:bg-sand-50"><?= icon('close', 'text-[18px]') ?><span class="hidden sm:inline">Iziet</span></a>
    </div>
  </div>
  <div class="container pb-3">
    <ol class="grid grid-cols-5 gap-2">
      <?php foreach (W::STEPS as $n => $label): $done = $n < $step || ($p['wizard_step'] > $n && $n !== $step); ?>
        <li>
          <a href="/panelis/sludinajums/<?= $n ?>" class="block group">
            <span class="block h-1.5 rounded-full <?= $n === $step ? 'bg-coral' : ($done ? 'bg-sage' : 'bg-sand') ?>"></span>
            <span class="hidden md:flex items-center gap-1.5 mt-2 text-xs <?= $n === $step ? 'text-coral-dark font-semibold' : ($done ? 'text-sage-dark' : 'text-muted') ?>">
              <?= $done ? icon('check_circle', 'text-[15px]', true) : '<span class="w-4 h-4 rounded-full border text-[10px] flex items-center justify-center">' . $n . '</span>' ?><?= $label ?>
            </span>
          </a>
        </li>
      <?php endforeach ?>
    </ol>
  </div>
</header>

<div class="container py-8 md:py-10 grid lg:grid-cols-[1fr_380px] gap-8 items-start">
  <main id="saturs" class="min-w-0"><?= $content ?></main>

  <aside class="lg:sticky lg:top-40 space-y-4">
    <p class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-muted"><span class="w-2 h-2 rounded-full bg-sage"></span>Priekšskatījums</p>
    <div class="card p-5 shadow-lift" data-preview>
      <div class="flex items-center gap-4">
        <span class="w-16 h-16 rounded-2xl overflow-hidden shrink-0 bg-sand-100"><?= $this->partial('tutor-photo', ['t' => ['avatar' => $user['avatar'], 'name' => $user['name']]]) ?></span>
        <div class="min-w-0">
          <p class="font-serif text-xl font-semibold truncate" data-preview-name><?= e($user['name']) ?></p>
          <p class="text-sm text-sage-dark font-medium truncate"><?= e(implode(' · ', array_slice(array_column($listings, 'subject'), 0, 3)) ?: 'Priekšmeti') ?></p>
        </div>
      </div>
      <p class="font-serif italic text-body mt-4 min-h-[3em]" data-preview-headline><?= $p['headline'] ? '„' . e($p['headline']) . '”' : '<span class="text-muted">„Tavs virsraksts parādīsies šeit”</span>' ?></p>
      <div class="flex flex-wrap gap-1.5 mt-3">
        <?php if ($p['teaches_online']): ?><span class="tag tag-sage">Tiešsaistē</span><?php endif ?>
        <?php if ($city): ?><span class="tag tag-sand"><?= icon('location_on', 'text-[13px]') ?><?= e($city['name'] . ($p['area_label'] ? ', ' . $p['area_label'] : '')) ?></span><?php endif ?>
        <?php if ($p['offers_trial']): ?><span class="tag tag-coral">Bezmaksas izmēģinājums</span><?php endif ?>
      </div>
      <div class="flex items-end justify-between mt-4 pt-4 border-t border-sand">
        <p><span class="text-xs text-muted">no</span> <b class="text-xl"><?= $minPrice ? money($minPrice) : '— €' ?></b><span class="text-xs text-muted"> / 60 min</span></p>
        <span class="btn btn-sm btn-accent pointer-events-none">Skatīt profilu</span>
      </div>
    </div>
    <div class="card p-5">
      <div class="flex items-center gap-4">
        <div class="relative w-14 h-14 shrink-0">
          <svg viewBox="0 0 36 36" class="w-14 h-14 -rotate-90"><circle cx="18" cy="18" r="15.5" fill="none" stroke="#ECE6DC" stroke-width="3.5"/><circle cx="18" cy="18" r="15.5" fill="none" stroke="#6E9E80" stroke-width="3.5" stroke-linecap="round" stroke-dasharray="<?= round($c['percent'] * 0.974, 1) ?> 100"/></svg>
          <span class="absolute inset-0 flex items-center justify-center text-xs font-bold"><?= $c['percent'] ?>%</span>
        </div>
        <div><p class="font-semibold">Profils aizpildīts <?= $c['percent'] ?>%</p><p class="text-xs text-muted"><?= $c['percent'] >= 100 ? 'Lieliski — viss aizpildīts!' : 'Pilnīgi profili saņem vairāk pieprasījumu.' ?></p></div>
      </div>
      <?php if ($c['tip']): ?><p class="mt-4 rounded-xl bg-ink text-white/90 text-sm p-4 flex gap-2"><?= icon('lightbulb', 'text-mustard text-[18px] shrink-0') ?><?= e($c['tip']) ?></p><?php endif ?>
    </div>
  </aside>
</div>
<?= $this->partial('scripts', ['scripts' => $this->scripts]) ?>
</body>
</html>
