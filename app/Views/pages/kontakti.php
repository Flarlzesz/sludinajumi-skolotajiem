<?php
/** @var App\Core\View $this */
$this->title = 'Kontakti';
?>
<?= $this->partial('page-hero', ['eyebrow' => 'Kontakti', 'title' => 'Sazinies ar mums', 'lead' => 'Jautājumi, ieteikumi vai sadarbības piedāvājumi — labprāt atbildēsim.']) ?>
<section class="container max-w-3xl py-14 grid sm:grid-cols-2 gap-5">
  <div class="card p-6"><?= icon('mail', 'text-coral text-[28px]') ?><h2 class="font-serif text-h4 mt-3">E-pasts</h2><p class="text-body mt-1">info@macitava.lv</p><p class="text-xs text-muted mt-2">Atbildam darba dienu laikā.</p></div>
  <div class="card p-6"><?= icon('help', 'text-sage text-[28px]') ?><h2 class="font-serif text-h4 mt-3">Biežākie jautājumi</h2><p class="text-body mt-1">Iespējams, atbilde jau ir mūsu BUJ sadaļā.</p><a href="/buj" class="link text-sm mt-2 inline-block">Atvērt BUJ →</a></div>
</section>
