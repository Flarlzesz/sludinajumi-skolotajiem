<?php
/** @var App\Core\View $this @var int $status @var string $message @var ?Throwable $debug */
$this->title = $status === 404 ? 'Lapa nav atrasta' : 'Kļūda';
$this->noindex = true;
$titles = [404 => 'Šeit nekā nav', 403 => 'Piekļuve liegta', 419 => 'Sesija beigusies', 429 => 'Uzgaidi mirkli', 500 => 'Kaut kas nogāja greizi'];
?>
<section class="container py-20 md:py-28 text-center">
  <p class="font-serif text-[110px] md:text-[150px] leading-none font-semibold text-sand-200 select-none"><?= (int) $status ?></p>
  <h1 class="font-serif text-h2 -mt-4"><?= e($titles[$status] ?? 'Kļūda') ?></h1>
  <p class="text-body mt-3 max-w-md mx-auto"><?= e($message) ?></p>
  <div class="flex flex-wrap justify-center gap-3 mt-8">
    <a href="/" class="btn btn-primary"><?= icon('home', 'text-[20px]') ?>Uz sākumlapu</a>
    <a href="/skolotaji" class="btn btn-ghost bg-white"><?= icon('search', 'text-[20px]') ?>Meklēt skolotāju</a>
  </div>
  <?php if (!empty($debug)): ?>
    <pre class="text-left text-xs bg-white border border-sand rounded-xl p-4 mt-10 overflow-auto max-h-[60vh]"><?= e(get_class($debug) . ': ' . $debug->getMessage() . "\n" . $debug->getFile() . ':' . $debug->getLine() . "\n\n" . $debug->getTraceAsString()) ?></pre>
  <?php endif ?>
</section>
