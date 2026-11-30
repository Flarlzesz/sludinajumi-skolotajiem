<?php /** @var App\Core\View $this */ $this->title = 'Reģistrēties'; $role = old('role', $role); ?>
<h1 class="font-serif text-h1">Izveido kontu</h1>
<p class="text-body mt-2">Bez maksas. Aizņem mazāk par minūti.</p>
<form method="post" action="/registreties" class="mt-8 space-y-5">
  <?= csrf_field() ?>
  <fieldset>
    <legend class="label">Es esmu…</legend>
    <div class="grid grid-cols-2 gap-3">
      <?php foreach (['student' => ['backpack', 'Skolēns vai vecāks', 'Meklēju skolotāju'], 'tutor' => ['co_present', 'Skolotājs', 'Vēlos mācīt']] as $k => [$ic, $t, $s]): ?>
        <label class="cursor-pointer">
          <input type="radio" name="role" value="<?= $k ?>" class="peer sr-only" <?= $role === $k ? 'checked' : '' ?>>
          <span class="block card p-4 border-2 peer-checked:border-ink peer-checked:shadow-lift transition">
            <?= icon($ic, 'text-[26px] text-coral') ?><b class="block text-sm mt-2"><?= $t ?></b><span class="block text-xs text-muted"><?= $s ?></span>
          </span>
        </label>
      <?php endforeach ?>
    </div>
  </fieldset>
  <label class="block"><span class="label">Vārds un uzvārds</span><input name="name" value="<?= e(old('name')) ?>" required minlength="3" maxlength="80" autocomplete="name" class="input <?= error('name') ? 'input-error' : '' ?>"><?= field_error('name') ?></label>
  <label class="block"><span class="label">E-pasts</span><input type="email" name="email" value="<?= e(old('email')) ?>" required autocomplete="email" class="input <?= error('email') ? 'input-error' : '' ?>"><?= field_error('email') ?></label>
  <label class="block"><span class="label">Parole <span class="font-normal text-muted">(vismaz 8 rakstzīmes)</span></span><input type="password" name="password" required minlength="8" autocomplete="new-password" class="input <?= error('password') ? 'input-error' : '' ?>"><?= field_error('password') ?></label>
  <label class="flex items-start gap-3 text-sm"><input type="checkbox" name="terms" value="1" class="check mt-0.5" required><span>Piekrītu <a href="/noteikumi" class="link" target="_blank">lietošanas noteikumiem</a> un <a href="/privatums" class="link" target="_blank">privātuma politikai</a>.</span></label>
  <?= field_error('terms') ?>
  <button class="btn btn-accent btn-lg w-full">Izveidot kontu</button>
</form>
<p class="text-sm text-center text-body mt-8">Jau ir konts? <a href="/ienakt" class="link font-semibold">Ienākt</a></p>
