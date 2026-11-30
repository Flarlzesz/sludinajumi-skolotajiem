<?php /** @var App\Core\View $this */ $this->title = 'Ienākt'; ?>
<h1 class="font-serif text-h1">Sveiks atpakaļ!</h1>
<p class="text-body mt-2">Ienāc, lai rezervētu nodarbības un sarakstītos ar skolotājiem.</p>
<form method="post" action="/ienakt" class="mt-8 space-y-5">
  <?= csrf_field() ?>
  <label class="block"><span class="label">E-pasts</span>
    <input type="email" name="email" value="<?= e(old('email')) ?>" required autocomplete="email" autofocus class="input <?= error('email') ? 'input-error' : '' ?>"><?= field_error('email') ?>
  </label>
  <label class="block"><span class="label flex justify-between">Parole <a href="/aizmirsu-paroli" class="font-normal text-muted hover:text-ink">Aizmirsi paroli?</a></span>
    <input type="password" name="password" required autocomplete="current-password" class="input">
  </label>
  <button class="btn btn-primary btn-lg w-full">Ienākt</button>
</form>
<p class="text-sm text-center text-body mt-8">Nav konta? <a href="/registreties" class="link font-semibold">Reģistrējies bez maksas</a></p>
<?php if (config('app.env') !== 'production'): ?>
  <div class="mt-8 rounded-xl border border-dashed border-sand p-4 text-xs text-muted">
    <p class="font-semibold text-ink mb-1">Demo konti (parole: demo1234)</p>
    <p>Skolotājs: skolotajs@macitava.lv · Skolēns: skolens@macitava.lv · Admin: admin@macitava.lv</p>
  </div>
<?php endif ?>
