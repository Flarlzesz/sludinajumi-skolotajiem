<?php
/** @var App\Core\View $this */
$this->title = 'Biežāk uzdotie jautājumi';
$faq = [
    'Skolēniem un vecākiem' => [
        ['Vai Mācītavas lietošana ir bez maksas?', 'Jā. Meklēšana, ziņas un rezervācijas pieprasījumi ir bez maksas. Par nodarbību tu maksā tieši skolotājam pēc jūsu vienošanās.'],
        ['Kā notiek samaksa par nodarbību?', 'Pirmajā versijā Mācītava neapstrādā maksājumus. Samaksas veidu (pārskaitījums, skaidra nauda) saskaņo ar skolotāju ziņās.'],
        ['Ko nozīmē „Pārbaudīts”?', 'Mācītavas komanda ir pārbaudījusi skolotāja identitāti un iesniegtos izglītības dokumentus.'],
        ['Vai varu atcelt rezervāciju?', 'Jā — sadaļā „Rezervācijas” vari atcelt nodarbību, kamēr tā vēl nav sākusies. Lūdzu, dari to laikus.'],
        ['Kā atstāt atsauksmi?', 'Pēc apstiprinātas nodarbības sadaļā „Rezervācijas” parādīsies poga „Novērtēt nodarbību”.'],
    ],
    'Skolotājiem' => [
        ['Cik maksā sludinājums?', 'Sludinājuma publicēšana ir bez maksas un bez komisijas.'],
        ['Kā skolēni redz manus brīvos laikus?', 'Panelī atzīmē, kurās dienās un stundās esi pieejams. Skolēni redz tikai brīvos laikus, un katru rezervāciju tu apstiprini vai noraidi.'],
        ['Kā kļūt par „Pārbaudītu” skolotāju?', 'Uzraksti mums uz info@macitava.lv un pievieno izglītības dokumentu kopijas. Pārbaude parasti aizņem 1–2 darba dienas.'],
        ['Vai varu uz laiku paslēpt sludinājumu?', 'Jā — sadaļā „Mani sludinājumi” vari apturēt visu profilu vai atsevišķus priekšmetus.'],
    ],
];
?>
<?= $this->partial('page-hero', ['eyebrow' => 'Palīdzība', 'title' => 'Biežāk uzdotie jautājumi']) ?>
<section class="container max-w-3xl py-14 md:py-20 space-y-12">
  <?php foreach ($faq as $group => $items): ?>
    <div>
      <h2 class="font-serif text-h3 mb-4"><?= e($group) ?></h2>
      <div class="space-y-3">
        <?php foreach ($items as [$q, $a]): ?>
          <details class="card group">
            <summary class="flex items-center justify-between gap-4 p-5 cursor-pointer list-none font-semibold"><?= e($q) ?><?= icon('expand_more', 'text-muted transition-transform group-open:rotate-180') ?></summary>
            <p class="px-5 pb-5 -mt-1 text-body"><?= e($a) ?></p>
          </details>
        <?php endforeach ?>
      </div>
    </div>
  <?php endforeach ?>
</section>
