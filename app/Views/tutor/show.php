<?php
/** @var App\Core\View $this */
$this->title = $t['name'] . ' — ' . implode(', ', array_column($listings, 'subject'));
$this->description = $t['headline'] ?? '';
$this->ogImage = $t['avatar'] ? absolute_url($t['avatar']) : null;
$this->script('profile');
$user = auth();
$minPrice = $listings ? min(array_column($listings, 'price_60')) : null;
$fav = in_array((int) $t['id'], $favIds, true);
$embed = video_embed($t['video_url'] ?? null);
$totalReviews = (int) $t['reviews_count'];
$canBook = !$user || $user['role'] === 'student';
?>
<div class="container pt-6 pb-16">
  <?php if ($t['status'] !== 'active'): ?>
    <div class="rounded-card bg-mustard-soft border border-mustard/50 px-5 py-3 mb-6 text-sm flex items-center gap-2"><?= icon('visibility_off', 'text-mustard-ink') ?>Šis profils vēl nav publicēts — to redzi tikai tu. <a href="/panelis/sludinajums" class="link font-semibold">Pabeigt sludinājumu</a></div>
  <?php endif ?>

  <nav class="text-[13px] text-muted flex items-center gap-1.5 flex-wrap" aria-label="Navigācijas ceļš">
    <a href="/" class="hover:text-ink">Sākums</a><?= icon('chevron_right', 'text-[16px]') ?>
    <?php if ($listings): ?><a href="/skolotaji/<?= e($listings[0]['subject_slug']) ?>" class="hover:text-ink"><?= e($listings[0]['subject']) ?></a><?= icon('chevron_right', 'text-[16px]') ?><?php endif ?>
    <span class="text-ink font-medium"><?= e($t['name']) ?></span>
  </nav>

  <div class="grid lg:grid-cols-[1fr_360px] gap-8 mt-5 items-start">
    <div class="min-w-0 space-y-6">
      <!-- Profila galva -->
      <section class="card p-5 sm:p-7">
        <div class="flex flex-col sm:flex-row gap-6">
          <div class="relative shrink-0 w-full sm:w-52 aspect-square sm:aspect-auto sm:h-56 rounded-2xl overflow-hidden bg-sand-100">
            <?= $this->partial('tutor-photo', ['t' => $t]) ?>
            <?php if ($embed): ?>
              <button type="button" class="absolute bottom-3 left-3 right-3 flex items-center gap-2 rounded-full bg-white/95 backdrop-blur pl-1.5 pr-3 py-1.5 text-sm font-medium shadow-card hover:bg-white" data-video-open="<?= e($embed) ?>">
                <span class="w-8 h-8 rounded-full bg-coral text-white flex items-center justify-center"><?= icon('play_arrow', 'text-[20px]', true) ?></span>Iepazīšanās video
              </button>
            <?php endif ?>
          </div>
          <div class="flex-1 min-w-0">
            <div class="flex items-start justify-between gap-3">
              <div>
                <h1 class="font-serif text-[2rem] sm:text-[2.5rem] leading-tight font-semibold flex items-center gap-2 flex-wrap"><?= e($t['name']) ?></h1>
                <?php if ($t['is_verified']): ?><span class="tag tag-sage mt-2"><?= icon('verified', 'text-[15px]', true) ?>Pārbaudīta identitāte un izglītība</span><?php endif ?>
              </div>
              <div class="flex items-center gap-1 shrink-0">
                <button type="button" class="btn btn-icon hover:bg-sand-50" data-share aria-label="Dalīties"><?= icon('ios_share') ?></button>
                <?php if (!$user || $user['role'] !== 'tutor'): ?><?= $this->partial('fav-button', ['tutorId' => $t['id'], 'active' => $fav, 'class' => 'relative']) ?><?php endif ?>
              </div>
            </div>
            <?php if ($t['headline']): ?><p class="font-serif italic text-lg sm:text-xl text-body mt-3 leading-snug">„<?= e($t['headline']) ?>”</p><?php endif ?>

            <dl class="grid grid-cols-3 gap-3 mt-5">
              <div class="rounded-xl bg-sand-50 p-3">
                <dt class="text-xs text-muted">Vērtējums</dt>
                <dd class="flex items-center gap-1 font-semibold mt-0.5"><?= icon('star', 'text-mustard text-[18px]', true) ?><?= $totalReviews ? rating($t['avg_rating']) : '—' ?> <span class="text-xs font-normal text-muted">(<?= $totalReviews ?>)</span></dd>
              </div>
              <div class="rounded-xl bg-sand-50 p-3">
                <dt class="text-xs text-muted">Nodarbības</dt>
                <dd class="font-semibold mt-0.5"><?= number_format((int) $t['lessons_count'], 0, ',', ' ') ?>+</dd>
              </div>
              <div class="rounded-xl bg-sand-50 p-3">
                <dt class="text-xs text-muted">Atbild</dt>
                <dd class="font-semibold mt-0.5"><?= e(response_time((int) $t['response_minutes'])) ?></dd>
              </div>
            </dl>

            <div class="flex flex-wrap gap-x-5 gap-y-2 mt-5 text-sm text-body">
              <span class="flex items-center gap-1.5"><?= icon('location_on', 'text-[18px] text-muted') ?><?= e($t['city'] . ($t['area_label'] ? ', ' . $t['area_label'] : '')) ?></span>
              <span class="flex items-center gap-1.5"><?= icon('translate', 'text-[18px] text-muted') ?><?= e(implode(', ', array_map(fn ($l) => LANGUAGES[$l] ?? $l, $t['languages']))) ?></span>
              <?php if ($t['experience_years']): ?><span class="flex items-center gap-1.5"><?= icon('workspace_premium', 'text-[18px] text-muted') ?><?= plural((int) $t['experience_years'], 'gadu', 'gads', 'gadi') ?> pieredze</span><?php endif ?>
            </div>
            <div class="flex flex-wrap gap-1.5 mt-4">
              <?php foreach ($formats as $f): ?><span class="tag tag-ink"><?= icon(format_icon($f), 'text-[14px]') ?><?= format_label($f) ?></span><?php endforeach ?>
              <?php if ($t['offers_trial']): ?><span class="tag tag-coral"><?= icon('redeem', 'text-[14px]') ?>Pirmā nodarbība 30 min bez maksas</span><?php endif ?>
            </div>
          </div>
        </div>
      </section>

      <!-- Cilnes -->
      <nav class="sticky top-16 md:top-[72px] z-20 -mx-5 px-5 md:mx-0 md:px-0 bg-cream/95 backdrop-blur py-2" data-tabs>
        <div class="flex gap-1 overflow-x-auto no-scrollbar">
          <?php foreach (['par-mani' => 'Par mani', 'cenas' => 'Priekšmeti un cenas', 'izglitiba' => 'Izglītība', 'atsauksmes' => "Atsauksmes ($totalReviews)"] as $id => $label): ?>
            <a href="#<?= $id ?>" class="shrink-0 px-4 h-9 inline-flex items-center rounded-full text-sm font-medium text-body hover:bg-white transition" data-tab="<?= $id ?>"><?= e($label) ?></a>
          <?php endforeach ?>
        </div>
      </nav>

      <section id="par-mani" class="card p-6 sm:p-8 scroll-mt-32">
        <h2 class="font-serif text-h3">Par mani</h2>
        <div class="prose-m mt-4 text-[15.5px]"><?= paragraphs($t['bio']) ?></div>
      </section>

      <section id="cenas" class="card p-6 sm:p-8 scroll-mt-32">
        <div class="flex items-end justify-between gap-3 flex-wrap">
          <h2 class="font-serif text-h3">Priekšmeti un cenas</h2>
          <?php if ($t['package_discount'] > 0): ?><span class="tag tag-sage"><?= icon('loyalty', 'text-[14px]') ?>10 nodarbību paka: −<?= (int) $t['package_discount'] ?>%</span><?php endif ?>
        </div>
        <div class="mt-5 overflow-x-auto -mx-2">
          <table class="w-full text-sm min-w-[480px]">
            <thead><tr class="text-left text-xs uppercase tracking-wider text-muted"><th class="font-semibold px-2 pb-3">Priekšmets</th><th class="font-semibold px-2 pb-3">Līmenis</th><th class="font-semibold px-2 pb-3 text-right">45 min</th><th class="font-semibold px-2 pb-3 text-right">60 min</th><th class="font-semibold px-2 pb-3 text-right">90 min</th></tr></thead>
            <tbody>
              <?php foreach ($listings as $l): ?>
                <tr class="border-t border-sand">
                  <td class="px-2 py-3.5 font-semibold"><span class="inline-flex items-center gap-2"><?= icon($l['icon'], 'text-[18px] text-muted') ?><?= e($l['subject']) ?></span></td>
                  <td class="px-2 py-3.5 text-body"><?= e($l['levels'] ?: '—') ?></td>
                  <td class="px-2 py-3.5 text-right"><?= $l['price_45'] ? money($l['price_45']) : '—' ?></td>
                  <td class="px-2 py-3.5 text-right font-semibold"><?= money($l['price_60']) ?></td>
                  <td class="px-2 py-3.5 text-right"><?= $l['price_90'] ? money($l['price_90']) : '—' ?></td>
                </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>
      </section>

      <?php if ($education): ?>
      <section id="izglitiba" class="card p-6 sm:p-8 scroll-mt-32">
        <h2 class="font-serif text-h3">Izglītība un pieredze</h2>
        <ol class="mt-5 space-y-5 relative before:absolute before:left-[7px] before:top-2 before:bottom-2 before:w-px before:bg-sand">
          <?php foreach ($education as $i => $ed): ?>
            <li class="relative pl-8">
              <span class="absolute left-0 top-1.5 w-[15px] h-[15px] rounded-full border-2 border-white <?= $i === 0 ? 'bg-sage' : 'bg-sand-300' ?> shadow-card"></span>
              <div class="flex items-start justify-between gap-3">
                <div>
                  <p class="font-semibold"><?= e($ed['title']) ?></p>
                  <p class="text-sm text-body"><?= e($ed['institution']) ?></p>
                </div>
                <span class="tag tag-sand shrink-0"><?= e(($ed['year_from'] ?? '') . ($ed['year_to'] ? ' – ' . $ed['year_to'] : ' – šobrīd')) ?></span>
              </div>
            </li>
          <?php endforeach ?>
        </ol>
      </section>
      <?php endif ?>

      <section id="atsauksmes" class="card p-6 sm:p-8 scroll-mt-32">
        <h2 class="font-serif text-h3">Skolēnu un vecāku atsauksmes</h2>
        <?php if ($totalReviews): ?>
          <div class="grid sm:grid-cols-[auto_1fr] gap-6 items-center mt-5 p-5 rounded-2xl bg-sand-50">
            <div class="text-center sm:pr-6 sm:border-r border-sand">
              <p class="font-serif text-5xl font-semibold"><?= rating($t['avg_rating']) ?></p>
              <p class="flex justify-center text-mustard mt-1"><?= str_repeat(icon('star', 'text-[18px]', true), (int) round((float) $t['avg_rating'])) ?></p>
              <p class="text-xs text-muted mt-1"><?= plural($totalReviews, 'atsauksmju', 'atsauksme', 'atsauksmes') ?></p>
            </div>
            <div class="space-y-1.5">
              <?php foreach ($distribution as $star => $n): $pct = $totalReviews ? round($n / $totalReviews * 100) : 0; ?>
                <div class="flex items-center gap-3 text-xs"><span class="w-3 text-muted"><?= $star ?></span><span class="flex-1 h-2 rounded-full bg-white overflow-hidden"><span class="block h-full rounded-full bg-mustard" style="width:<?= $pct ?>%"></span></span><span class="w-8 text-right text-muted"><?= $n ?></span></div>
              <?php endforeach ?>
            </div>
          </div>
          <div class="mt-6" data-reviews>
            <?php foreach ($reviews as $r): ?><?= $this->partial('review', ['r' => $r, 't' => $t]) ?><?php endforeach ?>
          </div>
          <?php if ($totalReviews > 3): ?>
            <button type="button" class="btn btn-ghost w-full mt-4" data-more-reviews="/skolotajs/<?= e($t['slug']) ?>/atsauksmes?no=3">Rādīt vairāk atsauksmju</button>
          <?php endif ?>
        <?php else: ?>
          <p class="text-body mt-4">Atsauksmju vēl nav. Pēc pirmās nodarbības skolēni varēs dalīties ar savu pieredzi.</p>
        <?php endif ?>
      </section>
    </div>

    <!-- Rezervācijas kartīte -->
    <aside class="lg:sticky lg:top-24 space-y-4" id="rezervet">
      <div class="card shadow-lift p-5 sm:p-6">
        <div class="flex items-end justify-between">
          <p><span class="text-sm text-muted">no</span> <b class="font-serif text-3xl"><?= $minPrice ? money($minPrice) : '—' ?></b><span class="text-sm text-muted"> / 60 min</span></p>
        </div>
        <?php if ($t['offers_trial']): ?><p class="tag tag-coral mt-3"><?= icon('redeem', 'text-[14px]') ?>Pirmā nodarbība 30 min bez maksas</p><?php endif ?>

        <?php if ($isOwner): ?>
          <a href="/panelis/sludinajums" class="btn btn-primary w-full mt-5"><?= icon('edit', 'text-[18px]') ?>Rediģēt profilu</a>
          <p class="text-xs text-muted mt-3 text-center">Šādi tavu profilu redz skolēni.</p>
        <?php elseif (!$canBook): ?>
          <p class="text-sm text-body mt-5 p-3 rounded-xl bg-sand-50">Rezervēt un rakstīt skolotājiem var skolēnu un vecāku konti.</p>
        <?php else: ?>
          <form method="post" action="/skolotajs/<?= e($t['slug']) ?>/rezervet" class="mt-5 space-y-4" data-booking data-slots-url="/api/skolotajs/<?= e($t['slug']) ?>/laiki">
            <?= csrf_field() ?>
            <?php if (count($formats) > 1): ?>
              <div>
                <p class="label">Nodarbības veids</p>
                <div class="grid grid-cols-<?= count($formats) ?> gap-1 p-1 rounded-full bg-sand-100">
                  <?php foreach ($formats as $i => $f): ?>
                    <label class="cursor-pointer"><input type="radio" name="format" value="<?= $f ?>" class="peer sr-only" <?= $i === 0 ? 'checked' : '' ?>><span class="block text-center h-8 leading-8 rounded-full text-[12.5px] font-medium text-body peer-checked:bg-white peer-checked:text-ink peer-checked:shadow-card"><?= $f === 'at_student' ? 'Mājās' : format_label($f) ?></span></label>
                  <?php endforeach ?>
                </div>
              </div>
            <?php else: ?>
              <input type="hidden" name="format" value="<?= e($formats[0] ?? 'online') ?>">
            <?php endif ?>

            <?php if (count($listings) > 1): ?>
              <label class="block"><span class="label">Priekšmets</span>
                <select name="listing_id" class="input h-11">
                  <?php foreach ($listings as $l): ?><option value="<?= (int) $l['id'] ?>" data-prices='<?= e(json_encode([45 => $l['price_45'], 60 => $l['price_60'], 90 => $l['price_90']])) ?>'><?= e($l['subject']) ?></option><?php endforeach ?>
                </select>
              </label>
            <?php elseif ($listings): ?>
              <input type="hidden" name="listing_id" value="<?= (int) $listings[0]['id'] ?>" data-prices='<?= e(json_encode([45 => $listings[0]['price_45'], 60 => $listings[0]['price_60'], 90 => $listings[0]['price_90']])) ?>'>
            <?php endif ?>

            <div>
              <p class="label">Ilgums</p>
              <div class="grid grid-cols-<?= $t['offers_trial'] ? 4 : 3 ?> gap-2">
                <?php if ($t['offers_trial']): ?>
                  <label class="cursor-pointer"><input type="radio" name="duration" value="30" class="peer sr-only"><span class="chip w-full justify-center h-10 text-[13px] peer-checked:bg-ink peer-checked:text-white peer-checked:border-ink" title="Bezmaksas iepazīšanās">30′</span></label>
                <?php endif ?>
                <?php foreach ([45, 60, 90] as $d): ?>
                  <label class="cursor-pointer"><input type="radio" name="duration" value="<?= $d ?>" class="peer sr-only" <?= $d === 60 ? 'checked' : '' ?>><span class="chip w-full justify-center h-10 px-1 text-[13px] peer-checked:bg-ink peer-checked:text-white peer-checked:border-ink"><?= $d ?>′</span></label>
                <?php endforeach ?>
              </div>
            </div>

            <div>
              <p class="label flex justify-between">Izvēlies laiku <span class="text-xs font-normal text-muted">Rīgas laiks</span></p>
              <div data-slot-days class="flex gap-2 overflow-x-auto no-scrollbar pb-1 -mx-1 px-1">
                <?php $first = true; foreach ($slots as $date => $times): ?>
                  <button type="button" class="shrink-0 w-[62px] rounded-xl border py-2 text-center transition <?= $first ? 'border-ink bg-ink text-white' : 'border-sand hover:border-ink/40' ?>" data-day="<?= $date ?>">
                    <span class="block text-[11px] opacity-75"><?= LV_DAYS_ABBR[(int) date('N', strtotime($date))] ?></span>
                    <span class="block text-sm font-semibold"><?= date('j', strtotime($date)) ?>.</span>
                  </button>
                <?php $first = false; endforeach ?>
              </div>
              <div data-slot-times class="grid grid-cols-4 gap-1.5 mt-3 max-h-48 overflow-y-auto">
                <?php $first = true; foreach ($slots as $date => $times): ?>
                  <?php foreach ($times as $tm): ?>
                    <label class="cursor-pointer <?= $first ? '' : 'hidden' ?>" data-for-day="<?= $date ?>"><input type="radio" name="slot" value="<?= "$date $tm" ?>" class="peer sr-only" required><span class="block text-center h-9 leading-9 rounded-lg border border-sand text-[13px] font-medium peer-checked:bg-sage peer-checked:text-white peer-checked:border-sage hover:border-sage"><?= $tm ?></span></label>
                  <?php endforeach ?>
                <?php $first = false; endforeach ?>
              </div>
              <?php if (!$slots): ?><p class="text-sm text-muted mt-2" data-no-slots>Tuvāko 2 nedēļu laikā brīvu laiku nav — uzraksti skolotājam ziņu.</p><?php endif ?>
            </div>

            <label class="block"><span class="label">Ziņa skolotājam <span class="font-normal text-muted">(nav obligāti)</span></span>
              <textarea name="note" rows="2" maxlength="500" class="input text-sm" placeholder="Piem., 11. klase, gatavojos kontroldarbam par logaritmiem"></textarea>
            </label>

            <div class="flex items-center justify-between text-sm pt-1"><span class="text-muted">Kopā</span><b class="text-lg" data-total><?= $minPrice ? money($listings[0]['price_60']) : '' ?></b></div>
            <button type="submit" class="btn btn-accent btn-lg w-full"><?= icon('event_available', 'text-[20px]') ?>Rezervēt nodarbību</button>
          </form>
          <details class="mt-3 group" id="rakstit">
            <summary class="btn btn-ghost w-full cursor-pointer list-none"><?= icon('chat_bubble', 'text-[18px]') ?>Rakstīt ziņu</summary>
            <form method="post" action="/skolotajs/<?= e($t['slug']) ?>/rakstit" class="mt-3 space-y-2">
              <?= csrf_field() ?>
              <textarea name="message" rows="3" required minlength="5" maxlength="2000" class="input text-sm" placeholder="Labdien! Vēlos uzzināt vairāk par…"></textarea>
              <button class="btn btn-primary w-full btn-sm">Nosūtīt</button>
            </form>
          </details>
          <p class="text-xs text-muted mt-4 flex gap-2"><?= icon('verified_user', 'text-[16px] text-sage shrink-0') ?>Rezervācija ir bezmaksas. Par nodarbību vienojies ar skolotāju pēc apstiprināšanas.</p>
        <?php endif ?>
      </div>
      <details class="text-center">
        <summary class="text-xs text-muted hover:text-ink cursor-pointer list-none inline-flex items-center gap-1"><?= icon('flag', 'text-[14px]') ?>Ziņot par sludinājumu</summary>
        <form method="post" action="/skolotajs/<?= e($t['slug']) ?>/zinot" class="card p-4 mt-2 text-left space-y-2">
          <?= csrf_field() ?>
          <textarea name="reason" rows="3" required minlength="10" maxlength="1000" class="input text-sm" placeholder="Kas nav kārtībā ar šo sludinājumu?"></textarea>
          <button class="btn btn-sm btn-soft w-full">Nosūtīt ziņojumu</button>
        </form>
      </details>
    </aside>
  </div>

  <?php if ($similar): ?>
    <section class="mt-16">
      <div class="flex items-end justify-between mb-6"><h2 class="font-serif text-h2">Līdzīgi skolotāji</h2><?php if ($listings): ?><a href="/skolotaji/<?= e($listings[0]['subject_slug']) ?>" class="text-sm font-semibold hover:text-coral">Skatīt visus →</a><?php endif ?></div>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach ($similar as $s): ?><?= $this->partial('tutor-card', ['t' => $s, 'favIds' => $favIds]) ?><?php endforeach ?>
      </div>
    </section>
  <?php endif ?>
</div>

<?php if ($canBook && !$isOwner): ?>
<div class="lg:hidden fixed inset-x-0 bottom-[60px] md:bottom-0 z-30 bg-white/95 backdrop-blur border-t border-sand px-5 py-3 flex items-center justify-between">
  <div><p class="text-xs text-muted"><?= e(short_name($t['name'])) ?></p><p class="font-semibold">no <?= $minPrice ? money($minPrice) : '—' ?> <span class="text-xs text-muted font-normal">/ 60 min</span></p></div>
  <a href="#rezervet" class="btn btn-accent"><?= icon('event_available', 'text-[18px]') ?>Rezervēt</a>
</div>
<?php endif ?>

<dialog class="backdrop:bg-ink/60 rounded-2xl p-0 w-[min(92vw,860px)] bg-black" data-video-dialog>
  <div class="aspect-video"><iframe class="w-full h-full" allow="autoplay; fullscreen" allowfullscreen title="Iepazīšanās video"></iframe></div>
  <form method="dialog" class="absolute top-2 right-2"><button class="btn btn-icon bg-white/90" aria-label="Aizvērt"><?= icon('close') ?></button></form>
</dialog>
