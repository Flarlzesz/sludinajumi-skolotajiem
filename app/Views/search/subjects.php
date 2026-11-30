<?php
/** @var App\Core\View $this @var array $grouped @var array $cities */
use App\Models\Taxonomy;

$this->title = 'Visi priekšmeti';
$this->description = 'Privātskolotāji matemātikā, valodās, eksaktajās zinātnēs, mūzikā, mākslā un programmēšanā. Izvēlies priekšmetu un atrodi skolotāju.';
?>
<section class="container py-12 md:py-16">
  <p class="eyebrow">Priekšmeti</p>
  <h1 class="font-serif text-h1 mt-2">Ko vēlies mācīties?</h1>
  <p class="text-body mt-3 max-w-2xl">Izvēlies priekšmetu, lai redzētu skolotājus, viņu cenas un brīvos laikus.</p>

  <div class="mt-12 space-y-12">
    <?php foreach ($grouped as $category => $items): ?>
      <section>
        <h2 class="font-serif text-h3 mb-5"><?= e($category) ?></h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
          <?php foreach ($items as $s): ?>
            <a href="/skolotaji/<?= e($s['slug']) ?>" class="group card card-hover p-4 flex items-center gap-3">
              <span class="w-11 h-11 rounded-xl <?= Taxonomy::colorClasses($s['color']) ?> flex items-center justify-center shrink-0 transition-transform group-hover:scale-110"><?= icon($s['icon'], 'text-[24px]') ?></span>
              <span class="min-w-0">
                <span class="block font-semibold text-[15px] truncate"><?= e($s['name']) ?></span>
                <span class="block text-[13px] text-muted"><?= plural((int) $s['tutors'], 'skolotāju', 'skolotājs', 'skolotāji') ?></span>
              </span>
            </a>
          <?php endforeach ?>
        </div>
      </section>
    <?php endforeach ?>
  </div>

  <section class="mt-16 card p-8">
    <h2 class="font-serif text-h3">Meklēt pēc pilsētas</h2>
    <div class="flex flex-wrap gap-2 mt-5">
      <a href="/skolotaji?vieta=tiessaiste" class="chip"><?= icon('videocam', 'text-[18px]') ?>Tiešsaistē</a>
      <?php foreach ($cities as $c): ?>
        <a href="/skolotaji?vieta=<?= e($c['slug']) ?>" class="chip"><?= e($c['name']) ?></a>
      <?php endforeach ?>
    </div>
  </section>
</section>
