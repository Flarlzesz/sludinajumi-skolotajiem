<?php
/** @var App\Core\View $this */
$this->title = 'Skolotājiem';
$this->description = 'Publicē privātskolotāja sludinājumu bez maksas un atrodi jaunus skolēnus.';
$benefits = [
    ['savings', 'Bez komisijas', 'Sludinājums ir bez maksas. Par nodarbību samaksu vienojies tieši ar skolēnu.'],
    ['calendar_month', 'Tavs grafiks', 'Atzīmē brīvos laikus — skolēni rezervē tikai tad, kad tev der, un tu apstiprini katru nodarbību.'],
    ['forum', 'Ziņas vienuviet', 'Visa sarakste ar skolēniem un vecākiem vienā vietā, bez telefona numura publicēšanas.'],
    ['trending_up', 'Redzamība', 'Panelī redzi profila skatījumus, pieprasījumus un atsauksmes.'],
];
$tips = [
    'Profila foto ar dabisku gaismu un smaidu — tas ir pirmais, ko skolēns redz.',
    'Virsrakstā pasaki, kā tieši tu palīdzi: „Sagatavoju matemātikas CE ar 90%+”.',
    'Atzīmē pieejamību vismaz 2 nedēļām — profili ar brīviem laikiem saņem vairāk rezervāciju.',
    'Piedāvā bezmaksas 30 minūšu iepazīšanos — tā mazina šaubas pirmajai tikšanās reizei.',
    'Atbildi uz ziņām dienas laikā — atbildes ātrums redzams tavā profilā.',
];
?>
<?= $this->partial('page-hero', ['eyebrow' => 'Privātskolotājiem', 'title' => 'Māci vairāk, meklē mazāk', 'lead' => 'Publicē sludinājumu bez maksas, nosaki savu likmi un grafiku, un ļauj skolēniem atrast tevi.']) ?>
<section class="container py-14 md:py-20">
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <?php foreach ($benefits as [$ic, $t, $x]): ?>
      <div class="reveal card p-6"><span class="w-12 h-12 rounded-2xl bg-sage-soft text-sage-dark flex items-center justify-center"><?= icon($ic, 'text-[26px]') ?></span><h2 class="font-serif text-h4 mt-4"><?= $t ?></h2><p class="text-body text-sm mt-2"><?= $x ?></p></div>
    <?php endforeach ?>
  </div>
  <div class="grid lg:grid-cols-2 gap-8 mt-16 items-start">
    <div>
      <p class="eyebrow">Padomi</p>
      <h2 class="font-serif text-h2 mt-2">Kā izveidot profilu, kas piesaista skolēnus</h2>
      <ul class="mt-6 space-y-3">
        <?php foreach ($tips as $tip): ?><li class="flex gap-3"><?= icon('check_circle', 'text-sage shrink-0 mt-0.5', true) ?><span class="text-body"><?= $tip ?></span></li><?php endforeach ?>
      </ul>
    </div>
    <div class="rounded-card bg-ink text-white p-8 md:p-10">
      <p class="eyebrow text-mustard">Izcelts sludinājums</p>
      <h3 class="font-serif text-h3 mt-3 text-white">Gribi būt redzams augstāk?</h3>
      <p class="text-white/75 mt-2">Pārbaudīti un aktīvi skolotāji ar labām atsauksmēm var saņemt „Izcelts skolotājs” statusu — tad tavs sludinājums rādās meklēšanas augšā un sākumlapā. Pirmajā versijā to piešķir Mācītavas komanda bez maksas.</p>
      <a href="/registreties?loma=skolotajs" class="btn btn-accent mt-6">Pievienot sludinājumu</a>
    </div>
  </div>
</section>
