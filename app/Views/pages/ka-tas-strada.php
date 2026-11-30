<?php
/** @var App\Core\View $this */
$this->title = 'Kā tas strādā';
$this->description = 'Kā Mācītavā atrast privātskolotāju un rezervēt nodarbību — trīs vienkārši soļi.';
$steps = [
    ['travel_explore', 'Atrodi skolotāju', 'Meklē pēc priekšmeta, līmeņa un pilsētas. Filtrē pēc cenas, pieejamības un vērtējuma. Profilā redzēsi pieredzi, cenas un īstas atsauksmes.'],
    ['event_available', 'Rezervē laiku vai uzraksti', 'Izvēlies brīvu laiku skolotāja kalendārā vai vispirms uzdod jautājumu ziņās. Daudzi skolotāji piedāvā bezmaksas 30 minūšu iepazīšanos.'],
    ['task_alt', 'Skolotājs apstiprina', 'Saņemsi apstiprinājumu ziņās un sadaļā „Rezervācijas”. Nodarbību vari pievienot savam kalendāram ar vienu klikšķi.'],
    ['rate_review', 'Mācies un novērtē', 'Pēc nodarbības atstāj atsauksmi — tā palīdz citiem skolēniem izvēlēties un skolotājiem augt.'],
];
?>
<?= $this->partial('page-hero', ['eyebrow' => 'Skolēniem un vecākiem', 'title' => 'Kā tas strādā?', 'lead' => 'No meklēšanas līdz pirmajai nodarbībai — dažās minūtēs un bez maksas.']) ?>
<section class="container max-w-4xl py-14 md:py-20">
  <ol class="space-y-5">
    <?php foreach ($steps as $i => [$ic, $title, $text]): ?>
      <li class="reveal card p-6 sm:p-8 flex gap-5 items-start">
        <span class="w-14 h-14 rounded-2xl bg-ink text-white flex items-center justify-center shrink-0"><?= icon($ic, 'text-[28px]') ?></span>
        <div><p class="eyebrow">Solis <?= $i + 1 ?></p><h2 class="font-serif text-h3 mt-1"><?= $title ?></h2><p class="text-body mt-2"><?= $text ?></p></div>
      </li>
    <?php endforeach ?>
  </ol>
  <div class="grid sm:grid-cols-2 gap-5 mt-12">
    <a href="/skolotaji" class="btn btn-accent btn-lg">Meklēt skolotāju</a>
    <a href="/pieprasijumi/jauns" class="btn btn-ghost btn-lg bg-white">Publicēt pieprasījumu</a>
  </div>
</section>
