<?php /** @var App\Core\View $this */ $this->title = 'Aizmirsi paroli'; ?>
<h1 class="font-serif text-h1">Aizmirsi paroli?</h1>
<p class="text-body mt-2">Ievadi savu e-pastu, un nosūtīsim saiti jaunas paroles iestatīšanai.</p>
<form method="post" action="/aizmirsu-paroli" class="mt-8 space-y-5">
  <?= csrf_field() ?>
  <label class="block"><span class="label">E-pasts</span><input type="email" name="email" value="<?= e(old('email')) ?>" required class="input <?= error('email') ? 'input-error' : '' ?>"><?= field_error('email') ?></label>
  <button class="btn btn-primary btn-lg w-full">Sūtīt saiti</button>
</form>
<p class="text-sm text-center mt-8"><a href="/ienakt" class="link">← Atpakaļ uz ienākšanu</a></p>
