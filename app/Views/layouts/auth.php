<?php /** @var App\Core\View $this */ $this->noindex = true; ?>
<!DOCTYPE html>
<html lang="lv">
<head><?= $this->partial('head') ?></head>
<body class="min-h-screen">
<?= $this->partial('flash') ?>
<div class="min-h-screen grid lg:grid-cols-2">
  <div class="flex flex-col px-5 sm:px-10 py-8">
    <a href="/" class="flex items-center gap-2.5 w-fit"><img src="/assets/img/logo-mark.svg" alt="" class="w-9 h-9"><span class="font-serif text-[22px] font-semibold">Mācītava</span></a>
    <main class="flex-1 flex items-center justify-center py-10">
      <div class="w-full max-w-md"><?= $content ?></div>
    </main>
    <p class="text-xs text-muted text-center">© <?= date('Y') ?> Mācītava · <a href="/privatums" class="hover:text-ink">Privātums</a> · <a href="/noteikumi" class="hover:text-ink">Noteikumi</a></p>
  </div>
  <aside class="hidden lg:block relative overflow-hidden bg-ink">
    <img src="/assets/img/photos/lesson-home.webp" alt="" class="absolute inset-0 w-full h-full object-cover opacity-80">
    <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/30 to-transparent"></div>
    <div class="absolute bottom-0 inset-x-0 p-12 text-white">
      <p class="font-serif text-3xl leading-snug max-w-md">„Beidzot saprotu, ko daru, nevis vienkārši iekaļu.”</p>
      <p class="text-white/70 mt-3 text-sm">Marta, 12. klase · matemātika</p>
    </div>
  </aside>
</div>
<?= $this->partial('scripts', ['scripts' => $this->scripts]) ?>
</body>
</html>
