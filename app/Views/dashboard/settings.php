<?php /** @var App\Core\View $this */ $this->title = 'Iestatījumi'; ?>
<h1 class="font-serif text-[2rem] md:text-h1">Iestatījumi</h1>
<div class="grid lg:grid-cols-2 gap-6 mt-8 items-start">
  <form method="post" action="/panelis/iestatijumi" enctype="multipart/form-data" class="card p-6 space-y-5">
    <?= csrf_field() ?>
    <h2 class="font-serif text-h4">Profils</h2>
    <div class="flex items-center gap-4">
      <?= avatar_html($u['avatar'], $u['name'], 'w-20 h-20', 'text-2xl') ?>
      <label class="btn btn-sm btn-ghost bg-white cursor-pointer"><?= icon('photo_camera', 'text-[18px]') ?>Mainīt foto<input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="sr-only" data-autoname></label>
    </div>
    <?= field_error('avatar') ?>
    <label class="block"><span class="label">Vārds un uzvārds</span><input name="name" value="<?= e(old('name', $u['name'])) ?>" required class="input <?= error('name') ? 'input-error' : '' ?>"><?= field_error('name') ?></label>
    <label class="block"><span class="label">E-pasts</span><input value="<?= e($u['email']) ?>" disabled class="input bg-sand-50 text-muted"></label>
    <label class="block"><span class="label">Tālrunis <span class="font-normal text-muted">(netiek publicēts)</span></span><input name="phone" value="<?= e(old('phone', $u['phone'])) ?>" class="input" placeholder="+371 …"></label>
    <label class="block"><span class="label">Pilsēta</span><select name="city_id" class="input"><option value="">—</option><?php foreach ($cities as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) $u['city_id'] === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach ?></select></label>
    <button class="btn btn-primary">Saglabāt</button>
  </form>
  <div class="space-y-6">
    <form method="post" action="/panelis/iestatijumi/parole" class="card p-6 space-y-4">
      <?= csrf_field() ?>
      <h2 class="font-serif text-h4">Parole</h2>
      <label class="block"><span class="label">Pašreizējā parole</span><input type="password" name="current_password" required class="input <?= error('current_password') ? 'input-error' : '' ?>" autocomplete="current-password"><?= field_error('current_password') ?></label>
      <label class="block"><span class="label">Jaunā parole</span><input type="password" name="password" required minlength="8" class="input <?= error('password') ? 'input-error' : '' ?>" autocomplete="new-password"><?= field_error('password') ?></label>
      <label class="block"><span class="label">Atkārto jauno paroli</span><input type="password" name="password_confirmation" required minlength="8" class="input" autocomplete="new-password"></label>
      <button class="btn btn-primary">Mainīt paroli</button>
    </form>
    <details class="card p-6">
      <summary class="font-semibold text-coral-dark cursor-pointer list-none flex items-center gap-2"><?= icon('delete', 'text-[20px]') ?>Dzēst kontu</summary>
      <form method="post" action="/panelis/iestatijumi/dzest" class="mt-4 space-y-3" data-confirm="Vai tiešām neatgriezeniski dzēst kontu un visus datus?">
        <?= csrf_field() ?>
        <p class="text-sm text-body">Tiks dzēsts tavs konts, profils, ziņas un rezervācijas. To nevar atsaukt.</p>
        <input type="password" name="password" required placeholder="Ievadi paroli apstiprināšanai" class="input <?= error('delete_password') ? 'input-error' : '' ?>"><?= field_error('delete_password') ?>
        <button class="btn bg-coral-dark text-white hover:bg-coral-ink">Dzēst kontu</button>
      </form>
    </details>
  </div>
</div>
