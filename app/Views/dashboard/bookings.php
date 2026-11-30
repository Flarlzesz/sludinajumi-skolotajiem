<?php
/** @var App\Core\View $this */
$this->title = 'Rezervācijas';
$toReview = $role === 'student' ? array_filter($past, fn ($b) => $b['status'] === 'confirmed' && !$b['review_id']) : [];
?>
<h1 class="font-serif text-[2rem] md:text-h1">Rezervācijas</h1>
<p class="text-body mt-1"><?= $role === 'tutor' ? 'Apstiprini jaunus pieprasījumus un pārskati savu grafiku.' : 'Tavas nodarbības un rezervāciju pieprasījumi.' ?></p>

<?php foreach ([['Gaida apstiprinājumu', $pending, 'hourglass_top'], ['Tuvākās nodarbības', $upcoming, 'event_available']] as [$title, $items, $ic]): ?>
  <section class="mt-8">
    <h2 class="font-serif text-h4 flex items-center gap-2 mb-3"><?= icon($ic, 'text-[22px]') ?><?= $title ?> <span class="text-muted font-sans text-sm font-normal">(<?= count($items) ?>)</span></h2>
    <div class="space-y-3">
      <?php foreach ($items as $b): ?><?= $this->partial('booking-row', ['b' => $b, 'role' => $role]) ?><?php endforeach ?>
      <?php if (!$items): ?><p class="card p-5 text-sm text-muted">Nav.</p><?php endif ?>
    </div>
  </section>
<?php endforeach ?>

<?php if ($toReview): ?>
  <section class="mt-8">
    <h2 class="font-serif text-h4 flex items-center gap-2 mb-3"><?= icon('star', 'text-[22px] text-mustard', true) ?>Novērtē nodarbības</h2>
    <div class="space-y-3">
      <?php foreach ($toReview as $b): ?>
        <form id="novertet-<?= (int) $b['id'] ?>" method="post" action="/panelis/rezervacijas/<?= (int) $b['id'] ?>/atsauksme" class="card p-5 scroll-mt-24 space-y-4">
          <?= csrf_field() ?>
          <p class="font-semibold"><?= e($b['tutor_name']) ?> · <?= e($b['subject'] ?? '') ?> · <?= e(lv_date($b['starts_at'])) ?></p>
          <fieldset class="flex flex-row-reverse justify-end gap-1" aria-label="Vērtējums">
            <?php for ($s = 5; $s >= 1; $s--): ?>
              <input type="radio" id="r<?= $b['id'] . '-' . $s ?>" name="rating" value="<?= $s ?>" class="peer sr-only" <?= $s === 5 ? 'checked' : '' ?> required>
              <label for="r<?= $b['id'] . '-' . $s ?>" class="cursor-pointer text-sand-300 hover:text-mustard [input:checked~&]:text-mustard" title="<?= $s ?>"><?= icon('star', 'text-[32px]', true) ?></label>
            <?php endfor ?>
          </fieldset>
          <textarea name="body" rows="3" required minlength="10" maxlength="1500" class="input" placeholder="Kas patika? Kas palīdzēja visvairāk?"></textarea>
          <button class="btn btn-primary btn-sm">Publicēt atsauksmi</button>
        </form>
      <?php endforeach ?>
    </div>
  </section>
<?php endif ?>

<section class="mt-10">
  <h2 class="font-serif text-h4 flex items-center gap-2 mb-3"><?= icon('history', 'text-[22px]') ?>Vēsture</h2>
  <div class="space-y-3 opacity-90">
    <?php foreach ($past as $b): ?><?= $this->partial('booking-row', ['b' => $b, 'role' => $role, 'actions' => false]) ?><?php endforeach ?>
    <?php if (!$past): ?><p class="card p-5 text-sm text-muted">Vēl nav aizvadītu nodarbību.</p><?php endif ?>
  </div>
</section>
