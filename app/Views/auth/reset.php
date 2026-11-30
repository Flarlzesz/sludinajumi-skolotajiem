<?php /** @var App\Core\View $this */ $this->title = 'Jauna parole'; ?>
<h1 class="font-serif text-h1">Jauna parole</h1>
<form method="post" action="/atjaunot-paroli/<?= e($token) ?>" class="mt-8 space-y-5">
  <?= csrf_field() ?>
  <label class="block"><span class="label">E-pasts</span><input type="email" name="email" value="<?= e(old('email', $email)) ?>" required class="input <?= error('email') ? 'input-error' : '' ?>"><?= field_error('email') ?></label>
  <label class="block"><span class="label">Jaunā parole</span><input type="password" name="password" required minlength="8" autocomplete="new-password" class="input <?= error('password') ? 'input-error' : '' ?>"><?= field_error('password') ?></label>
  <label class="block"><span class="label">Atkārto paroli</span><input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="input"></label>
  <button class="btn btn-primary btn-lg w-full">Saglabāt paroli</button>
</form>
