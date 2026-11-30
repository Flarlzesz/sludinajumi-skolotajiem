<?php
/** @var App\Core\View $this */
use App\Models\Favorite;
use App\Models\Taxonomy;

$this->script('home');
$favIds = Favorite::ids(auth()['id'] ?? null);
$chips = ['Matemātika', 'Angļu valoda', 'Fizika', 'Latviešu valoda', 'Klavierspēle', 'Programmēšana', 'Sagatavošanās CE'];
$tutorCount = (int) ($stats['tutors'] ?? 0);
?>

<!-- 1. HERO -->
<section class="relative overflow-hidden">
  <div aria-hidden="true" class="pointer-events-none absolute -top-40 -right-40 w-[560px] h-[560px] rounded-full bg-mustard-soft/70 blur-3xl"></div>
  <div aria-hidden="true" class="pointer-events-none absolute top-1/2 -left-48 w-[420px] h-[420px] rounded-full bg-sage-soft/60 blur-3xl"></div>

  <div class="container relative grid lg:grid-cols-12 gap-10 lg:gap-8 items-center pt-10 pb-14 md:pt-16 md:pb-20 lg:pt-20 lg:pb-24">
    <div class="lg:col-span-7">

      <h1 class="font-serif text-[2.6rem] leading-[1.05] sm:text-6xl lg:text-[4.2rem] font-semibold tracking-tight text-ink animate-fade-up" style="animation-delay:.08s">
        Atrodi savu
        <span class="relative inline-block whitespace-nowrap">ideālo
          <svg class="absolute left-0 -bottom-1 w-full h-[0.35em] text-mustard" viewBox="0 0 200 20" preserveAspectRatio="none" aria-hidden="true">
            <path d="M3 14 C 50 4, 120 4, 197 11" fill="none" stroke="currentColor" stroke-width="7" stroke-linecap="round" stroke-dasharray="300" class="animate-draw"/>
          </svg>
        </span><br class="hidden sm:block">
        privātskolotāju
      </h1>
      <p class="mt-5 text-lg text-body max-w-xl animate-fade-up" style="animation-delay:.16s">
        Pārbaudīti skolotāji matemātikā, valodās, mūzikā un vēl <?= plural((int) $stats['subjects'] - 3, 'priekšmetos', 'priekšmetā', 'priekšmetos') ?> — klātienē tavā pilsētā vai tiešsaistē no mājām.
      </p>

      <div class="mt-8 animate-fade-up" style="animation-delay:.24s">
        <?= $this->partial('search-pill', compact('subjects', 'levels', 'cities')) ?>
      </div>

      <div class="flex flex-wrap items-center gap-2 mt-5 animate-fade-up" style="animation-delay:.32s">
        <span class="text-sm text-muted mr-1">Populāri:</span>
        <?php foreach ($chips as $c): $s = Taxonomy::subject($c); ?>
          <a href="/skolotaji/<?= e($s['slug'] ?? slugify($c)) ?>" class="chip h-8 text-[13px] bg-white/70 hover:bg-white"><?= e($c) ?></a>
        <?php endforeach ?>
      </div>

      <dl class="mt-10 grid grid-cols-3 max-w-lg gap-4 animate-fade-up" style="animation-delay:.4s">
        <div><dt class="sr-only">Skolotāji</dt><dd class="font-serif text-3xl font-semibold" data-count="<?= $tutorCount ?>"><?= $tutorCount ?></dd><p class="text-[13px] text-muted">aktīvi skolotāji</p></div>
        <div><dt class="sr-only">Nodarbības</dt><dd class="font-serif text-3xl font-semibold" data-count="<?= (int) $stats['lessons'] ?>"><?= number_format((int) $stats['lessons'], 0, ',', ' ') ?></dd><p class="text-[13px] text-muted">aizvadītas nodarbības</p></div>
        <div><dt class="sr-only">Vērtējums</dt><dd class="font-serif text-3xl font-semibold flex items-center gap-1"><?= rating($stats['rating']) ?><?= icon('star', 'text-mustard text-[26px]', true) ?></dd><p class="text-[13px] text-muted"><?= plural((int) $stats['reviews'], 'atsauksmju', 'atsauksme', 'atsauksmes') ?></p></div>
      </dl>
    </div>

    <!-- Hero animācija -->
    <div class="lg:col-span-5 relative animate-fade-up" style="animation-delay:.2s">
      <div class="relative mx-auto max-w-[520px]">
        <div class="relative rounded-[28px] overflow-hidden shadow-pop ring-1 ring-ink/5 bg-sand-50 aspect-[6/5]">
          <video class="w-full h-full object-cover" autoplay muted loop playsinline preload="metadata"
                 poster="/assets/video/hero-poster.jpg" data-hero-video aria-label="Animācija: skolēns meklē un rezervē nodarbību pie skolotāja">
            <source src="/assets/video/hero.webm" type="video/webm">
            <source src="/assets/video/hero.mp4" type="video/mp4">
          </video>
        </div>
        <div class="absolute -left-4 sm:-left-8 bottom-16 card shadow-pop px-4 py-2.5 flex items-center gap-2 rotate-[-3deg] animate-fade-up" style="animation-delay:.6s">
          <?= icon('star', 'text-mustard', true) ?><b class="text-sm"><?= rating($stats['rating']) ?></b><span class="text-sm text-muted">vidējais vērtējums</span>
        </div>
        <div class="absolute -right-3 sm:-right-5 -top-5 card shadow-pop px-4 py-2.5 flex items-center gap-2 rotate-[2deg] animate-fade-up" style="animation-delay:.75s">
          <?= icon('redeem', 'text-coral') ?><span class="text-sm font-medium">Pirmā nodarbība bez maksas</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 2. PRIEKŠMETI -->
<section class="py-16 md:py-20">
  <div class="container">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-10 reveal">
      <div>
        <p class="eyebrow">Kategorijas</p>
        <h2 class="font-serif text-h2 mt-2">Populārākie priekšmeti</h2>
      </div>
      <a href="/prieksmeti" class="inline-flex items-center gap-1.5 text-sm font-semibold hover:text-coral transition group">Visi priekšmeti <?= icon('arrow_forward', 'text-[18px] transition-transform group-hover:translate-x-1') ?></a>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
      <?php foreach ($popular as $i => $s): ?>
        <a href="/skolotaji/<?= e($s['slug']) ?>" class="reveal group card card-hover p-4 sm:p-5 flex items-center gap-3 sm:gap-4" style="transition-delay:<?= $i * 40 ?>ms">
          <span class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl <?= Taxonomy::colorClasses($s['color']) ?> flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-6"><?= icon($s['icon'], 'text-[26px]') ?></span>
          <span class="min-w-0">
            <span class="block font-semibold text-[15px] sm:text-base truncate"><?= e($s['name']) ?></span>
            <span class="block text-[13px] text-muted"><?= plural((int) $s['tutors'], 'skolotāju', 'skolotājs', 'skolotāji') ?></span>
          </span>
        </a>
      <?php endforeach ?>
    </div>
  </div>
</section>

<!-- 3. IETEIKTIE SKOLOTĀJI -->
<section class="py-16 md:py-20 bg-sand-50 border-y border-sand">
  <div class="container">
    <div class="flex items-end justify-between gap-4 mb-10 reveal">
      <div>
        <p class="eyebrow">Ieteikumi</p>
        <h2 class="font-serif text-h2 mt-2">Ieteiktie skolotāji</h2>
      </div>
      <div class="hidden sm:flex items-center gap-2">
        <button type="button" class="btn btn-icon bg-white shadow-card hover:shadow-lift" data-carousel-prev="tutors" aria-label="Iepriekšējie"><?= icon('arrow_back') ?></button>
        <button type="button" class="btn btn-icon bg-white shadow-card hover:shadow-lift" data-carousel-next="tutors" aria-label="Nākamie"><?= icon('arrow_forward') ?></button>
      </div>
    </div>
    <div class="-mx-5 px-5 md:-mx-8 md:px-8 lg:mx-0 lg:px-0 flex gap-4 sm:gap-5 overflow-x-auto snap-x snap-mandatory no-scrollbar pb-2" data-carousel="tutors">
      <?php foreach ($featured as $t): ?>
        <div class="snap-start shrink-0 w-[78%] sm:w-[45%] lg:w-[calc(25%-15px)]">
          <?= $this->partial('tutor-card', ['t' => $t, 'favIds' => $favIds]) ?>
        </div>
      <?php endforeach ?>
    </div>
    <div class="text-center mt-10">
      <a href="/skolotaji" class="btn btn-lg btn-primary">Skatīt visus skolotājus <?= icon('arrow_forward', 'text-[20px]') ?></a>
    </div>
  </div>
</section>

<!-- 4. KĀ TAS STRĀDĀ -->
<section class="py-16 md:py-24">
  <div class="container">
    <div class="text-center max-w-2xl mx-auto mb-12 reveal">
      <p class="eyebrow">Vienkāršs process</p>
      <h2 class="font-serif text-h2 mt-2">Kā tas strādā?</h2>
      <p class="text-body mt-3">Trīs soļi no meklēšanas līdz pirmajai nodarbībai.</p>
    </div>
    <ol class="grid md:grid-cols-3 gap-5 relative">
      <?php
      $steps = [
          ['travel_explore', 'bg-ink-100 text-ink', 'Meklē', 'Filtrē pēc priekšmeta, cenas, vietas un pieejamības. Salīdzini profilus un īstas atsauksmes.'],
          ['forum', 'bg-sage-soft text-sage-dark', 'Sazinies', 'Uzraksti skolotājam vai uzreiz izvēlies brīvu laiku. Daudzi piedāvā bezmaksas iepazīšanos.'],
          ['emoji_events', 'bg-coral-soft text-coral-ink', 'Mācies', 'Nodarbības klātienē vai tiešsaistē. Pēc nodarbības dalies ar atsauksmi un palīdzi citiem.'],
      ];
      foreach ($steps as $i => [$ic, $col, $title, $text]): ?>
        <li class="reveal card p-7 relative overflow-hidden" style="transition-delay:<?= $i * 90 ?>ms">
          <span class="absolute -right-2 -top-6 font-serif text-[120px] font-semibold text-sand-100 leading-none select-none" aria-hidden="true">0<?= $i + 1 ?></span>
          <span class="relative w-12 h-12 rounded-2xl <?= $col ?> flex items-center justify-center"><?= icon($ic, 'text-[26px]') ?></span>
          <h3 class="relative font-serif text-h4 mt-5"><?= $i + 1 ?>. <?= $title ?></h3>
          <p class="relative text-body mt-2"><?= $text ?></p>
        </li>
      <?php endforeach ?>
    </ol>
  </div>
</section>

<!-- 5. DIVI CTA -->
<section class="pb-16 md:pb-24">
  <div class="container grid md:grid-cols-2 gap-5">
    <div class="reveal relative overflow-hidden rounded-card border border-sand bg-gradient-to-br from-white to-coral-soft/40 p-8 md:p-10">
      <p class="eyebrow text-coral-dark">Skolēniem un vecākiem</p>
      <h3 class="font-serif text-h3 mt-3">Nevari atrast īsto?</h3>
      <p class="text-body mt-2 max-w-md">Publicē pieprasījumu ar savām vēlmēm, budžetu un grafiku — piemēroti skolotāji paši piedāvās nodarbības.</p>
      <a href="/pieprasijumi/jauns" class="btn btn-ghost bg-white mt-6">Publicēt pieprasījumu <?= icon('edit_note', 'text-[20px]') ?></a>
      <?= icon('contact_support', 'absolute -right-4 -bottom-6 text-[150px] text-coral/10') ?>
    </div>
    <div class="reveal relative overflow-hidden rounded-card bg-ink text-white p-8 md:p-10" style="transition-delay:90ms">
      <p class="eyebrow text-mustard">Privātskolotājiem</p>
      <h3 class="font-serif text-h3 mt-3 text-white">Esi skolotājs?</h3>
      <p class="text-white/75 mt-2 max-w-md">Publicē sludinājumu bez maksas, nosaki savu stundas likmi un grafiku un atrodi jaunus skolēnus.</p>
      <a href="/registreties?loma=skolotajs" class="btn btn-accent mt-6">Kļūt par skolotāju <?= icon('arrow_forward', 'text-[20px]') ?></a>
      <?= icon('co_present', 'absolute -right-4 -bottom-6 text-[150px] text-white/[.06]') ?>
    </div>
  </div>
</section>

<!-- 6. ATSAUKSMES -->
<?php if ($testimonials): ?>
<section class="pb-20 md:pb-28">
  <div class="container">
    <div class="text-center max-w-2xl mx-auto mb-12 reveal">
      <p class="eyebrow">Atsauksmes</p>
      <h2 class="font-serif text-h2 mt-2">Ko saka skolēni un vecāki</h2>
    </div>
    <div class="grid md:grid-cols-3 gap-5">
      <?php foreach ($testimonials as $i => $r): ?>
        <figure class="reveal card p-7 flex flex-col" style="transition-delay:<?= $i * 90 ?>ms">
          <div class="flex gap-0.5 text-mustard"><?= str_repeat(icon('star', 'text-[18px]', true), (int) $r['rating']) ?></div>
          <blockquote class="font-serif italic text-lg leading-relaxed mt-4 flex-1">„<?= e($r['body']) ?>”</blockquote>
          <figcaption class="flex items-center gap-3 mt-6 pt-5 border-t border-sand">
            <?= avatar_html($r['student_avatar'], $r['student_name'], 'w-11 h-11') ?>
            <span>
              <b class="block text-sm"><?= e(short_name($r['student_name'])) ?></b>
              <span class="block text-xs text-muted"><?= e($r['subject_label']) ?> pie <a class="link" href="/skolotajs/<?= e($r['tutor_slug']) ?>"><?= e(short_name($r['tutor_name'])) ?></a></span>
            </span>
          </figcaption>
        </figure>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>
