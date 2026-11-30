<?php /** @var App\Core\View $this */ ?>
<!DOCTYPE html>
<html lang="lv">
<head>
<?= $this->partial('head', ['__view' => $this]) ?>
</head>
<body class="min-h-screen flex flex-col <?= e($this->bodyClass) ?>">
<a href="#saturs" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] btn btn-primary">Pāriet uz saturu</a>
<?= $this->partial('header') ?>
<?= $this->partial('flash') ?>
<main id="saturs" class="flex-1 pb-20 md:pb-0">
<?= $content ?>
</main>
<?= $this->partial('footer') ?>
<?= $this->partial('mobile-nav') ?>
<?= $this->partial('scripts', ['scripts' => $this->scripts]) ?>
</body>
</html>
