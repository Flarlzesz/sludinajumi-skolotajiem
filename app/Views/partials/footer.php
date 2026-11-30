<?php
$cols = [
    'Skolēniem' => [['/skolotaji', 'Meklēt skolotāju'], ['/prieksmeti', 'Priekšmeti'], ['/pieprasijumi/jauns', 'Publicēt pieprasījumu'], ['/ka-tas-strada', 'Kā tas strādā']],
    'Skolotājiem' => [['/registreties?loma=skolotajs', 'Pievienot sludinājumu'], ['/pieprasijumi', 'Skolēnu pieprasījumi'], ['/skolotajiem', 'Padomi skolotājiem']],
    'Mācītava' => [['/par-mums', 'Par mums'], ['/buj', 'Biežāk uzdotie jautājumi'], ['/kontakti', 'Kontakti']],
    'Juridiskā informācija' => [['/noteikumi', 'Lietošanas noteikumi'], ['/privatums', 'Privātuma politika'], ['/sikdatnes', 'Sīkdatnes']],
];
?>
<footer class="bg-ink text-white/80 mt-auto">
  <div class="container py-14 md:py-16">
    <div class="grid grid-cols-2 md:grid-cols-6 gap-10">
      <div class="col-span-2">
        <a href="/" class="inline-flex items-center gap-2.5">
          <img src="/assets/img/logo-mark.svg" alt="" class="w-9 h-9 rounded-[11px] ring-1 ring-white/15" width="36" height="36">
          <span class="font-serif text-2xl font-semibold text-white">Mācītava</span>
        </a>
        <p class="mt-4 text-sm leading-relaxed max-w-xs text-white/65">Zināšanas tuvāk par tevi. Privātskolotāji visā Latvijā — klātienē vai tiešsaistē.</p>
      </div>
      <?php foreach ($cols as $title => $links): ?>
        <div>
          <h3 class="font-sans text-sm font-semibold text-white mb-4"><?= $title ?></h3>
          <ul class="space-y-2.5">
            <?php foreach ($links as [$href, $label]): ?>
              <li><a href="<?= $href ?>" class="text-sm text-white/65 hover:text-white transition-colors"><?= $label ?></a></li>
            <?php endforeach ?>
          </ul>
        </div>
      <?php endforeach ?>
    </div>
    <div class="mt-12 pt-6 border-t border-white/10 flex flex-col sm:flex-row gap-3 justify-between text-xs text-white/50">
      <p>© <?= date('Y') ?> Mācītava. Visas tiesības aizsargātas.</p>
      <p>Veidots Latvijā ar <span class="text-coral">♥</span> pret mācīšanos</p>
    </div>
  </div>
</footer>
