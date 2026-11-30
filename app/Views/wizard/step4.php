<?php
/** @var App\Core\View $this */
use App\Controllers\Dashboard\ListingWizardController as W;
$this->title = 'Pieejamība';
?>
<p class="eyebrow text-sage-dark">Solis 4 no 5</p>
<h1 class="font-serif text-[2rem] md:text-h1 mt-1">Kad tu esi pieejams?</h1>
<p class="text-body mt-2">Atzīmē laikus, kad parasti vari vadīt nodarbības. Skolēni varēs rezervēt tikai šajos logos, un katru rezervāciju tu apstiprināsi.</p>
<form method="post" action="/panelis/sludinajums/4" class="mt-8" data-wizard>
  <?= csrf_field() ?>
  <?= field_error('slots') ?>
  <div class="card p-4 sm:p-6 overflow-x-auto">
    <table class="w-full min-w-[560px] border-separate border-spacing-1.5">
      <thead><tr><th></th><?php foreach (LV_DAYS_ABBR as $n => $d): ?><th class="text-xs font-semibold text-muted pb-1"><?= $d ?></th><?php endforeach ?></tr></thead>
      <tbody>
        <?php foreach (W::BLOCKS as $h): ?>
          <tr>
            <th class="text-xs font-medium text-muted text-right pr-2 whitespace-nowrap"><?= sprintf('%02d–%02d', $h, $h + 2) ?></th>
            <?php for ($d = 1; $d <= 7; $d++): ?>
              <td><label class="block cursor-pointer"><input type="checkbox" name="slots[<?= $d ?>][]" value="<?= $h ?>" class="peer sr-only" <?= !empty($grid[$d][$h]) ? 'checked' : '' ?>><span class="block h-10 rounded-lg border border-sand bg-white peer-checked:bg-sage peer-checked:border-sage peer-focus-visible:ring-2 peer-focus-visible:ring-ink/30 hover:border-sage transition flex items-center justify-center text-white"><?= icon('check', 'text-[18px] opacity-0 [input:checked+span_&]:opacity-100') ?></span></label></td>
            <?php endfor ?>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
    <div class="flex flex-wrap gap-2 mt-4">
      <button type="button" class="chip h-8 text-[13px]" data-fill="weekday-evenings">Darbdienu vakari</button>
      <button type="button" class="chip h-8 text-[13px]" data-fill="weekends">Brīvdienas</button>
      <button type="button" class="chip h-8 text-[13px]" data-fill="clear">Notīrīt</button>
    </div>
  </div>
  <p class="text-xs text-muted mt-3 flex items-center gap-1"><?= icon('info', 'text-[15px]') ?>Rīgas laiks. Rezervācijas iespējamas vismaz 3 stundas iepriekš, 2 nedēļas uz priekšu.</p>
  <?= $this->partial('../wizard/_nav', ['step' => 4]) ?>
</form>
