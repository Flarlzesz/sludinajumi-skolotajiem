<?php
/** @var App\Core\View $this */
$siteName = 'Mācītava';
$pageTitle = $this->title ? $this->title . ' — ' . $siteName : $siteName . ' — privātskolotāju sludinājumi Latvijā';
$desc = $this->description ?? 'Atrodi pārbaudītu privātskolotāju matemātikā, valodās, mūzikā un citos priekšmetos — klātienē vai tiešsaistē visā Latvijā.';
$canonical = $this->canonical ?? absolute_url(App\Core\Request::current()->path);
$og = $this->ogImage ?? absolute_url('/assets/img/og-image.png');
?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<?php if ($this->noindex): ?><meta name="robots" content="noindex, nofollow"><?php endif ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:title" content="<?= e($this->title ?? $pageTitle) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($og) ?>">
<meta property="og:locale" content="lv_LV">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#FAF7F2">
<meta name="csrf-token" content="<?= e(csrf_token()) ?>">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,300..500,0..1,0&display=block">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
<?php foreach ($this->styles as $href): ?><link rel="stylesheet" href="<?= e($href) ?>"><?php endforeach ?>
<?= implode("\n", $this->head) ?>
