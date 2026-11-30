<?php
/** @var App\Core\View $this */
$this->title = 'Pārskats';
$this->script('dashboard-chart');
$hour = (int) date('G');
$greet = $hour < 11 ? 'Labrīt' : ($hour < 18 ? 'Labdien' : 'Labvakar');
$c = $completeness;
$todayCount = count(array_filter($upcoming, fn ($b) => date('Y-m-d', strtotime($b['starts_at'])) === date('Y-m-d')));
?>
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
  <div>
    <h1 class="font-serif text-[2rem] md:text-h1"><?= $greet ?>, <?= e(first_name($u['name'])) ?>! 👋</h1>
    <p class="text-body mt-1"><?= $todayCount ? 'Šodien tev ir ' . plural($todayCount, 'nodarbību', 'nodarbība', 'nodarbības') . '.' : 'Šodien nodarbību nav — laiks atbildēt uz pieprasījumiem.' ?></p>
  </div>
  <a href="/panelis/sludinajums" class="btn btn-accent"><?= icon('edit', 'text-[18px]') ?>Rediģēt sludinājumu</a>
</div>

<?php if ($profile['status'] !== 'active' || $c['percent'] < 100): ?>
  <div class="card p-5 mt-6 flex flex-col sm:flex-row sm:items-center gap-5 <?= $profile['status'] !== 'active' ? 'ring-2 ring-mustard/60' : '' ?>">
    <div class="relative w-16 h-16 shrink-0">
      <svg viewBox="0 0 36 36" class="w-16 h-16 -rotate-90"><circle cx="18" cy="18" r="15.5" fill="none" stroke="#ECE6DC" stroke-width="3.5"/><circle cx="18" cy="18" r="15.5" fill="none" stroke="#6E9E80" stroke-width="3.5" stroke-linecap="round" stroke-dasharray="<?= round($c['percent'] * 0.974, 1) ?> 100"/></svg>
      <span class="absolute inset-0 flex items-center justify-center text-sm font-bold"><?= $c['percent'] ?>%</span>
    </div>
    <div class="flex-1">
      <p class="font-semibold"><?= $profile['status'] !== 'active' ? 'Tavs sludinājums vēl nav publicēts' : 'Profils aizpildīts ' . $c['percent'] . '%' ?></p>
      <p class="text-sm text-body"><?= e($c['tip'] ?? 'Pabeidz sludinājumu, lai skolēni tevi atrastu.') ?></p>
    </div>
    <a href="/panelis/sludinajums" class="btn btn-primary btn-sm shrink-0"><?= $profile['status'] !== 'active' ? 'Pabeigt un publicēt' : 'Uzlabot profilu' ?></a>
  </div>
<?php endif ?>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
  <?php foreach ([
      ['visibility', 'bg-ink-100 text-ink', 'Profila skatījumi', number_format($views30, 0, ',', ' '), $viewsChange !== null ? ($viewsChange >= 0 ? '+' : '') . $viewsChange . '% pret iepriekšējām 30 d.' : 'pēdējās 30 dienās'],
      ['pending_actions', 'bg-coral-soft text-coral-ink', 'Gaida apstiprinājumu', $pendingCount, $pendingCount ? 'atbildi pēc iespējas ātrāk' : 'viss apstrādāts'],
      ['event_available', 'bg-sage-soft text-sage-dark', 'Rezervētas nodarbības', $upcomingCount, 'nākamajās dienās'],
      ['star', 'bg-mustard-soft text-mustard-ink', 'Vidējais vērtējums', $profile['reviews_count'] ? rating($profile['avg_rating']) : '—', plural((int) $profile['reviews_count'], 'atsauksmju', 'atsauksme', 'atsauksmes')],
  ] as [$ic, $col, $label, $val, $sub]): ?>
    <div class="card p-5">
      <div class="flex items-start justify-between gap-2"><p class="text-sm text-body"><?= $label ?></p><span class="w-10 h-10 rounded-full <?= $col ?> flex items-center justify-center shrink-0"><?= icon($ic, 'text-[20px]') ?></span></div>
      <p class="font-serif text-3xl font-semibold mt-2"><?= $val ?></p>
      <p class="text-xs text-muted mt-1"><?= e($sub) ?></p>
    </div>
  <?php endforeach ?>
</div>

<section class="card p-5 sm:p-7 mt-6">
  <div class="flex items-center justify-between gap-3">
    <div><h2 class="font-serif text-h4">Skatījumi pēdējās 30 dienās</h2><p class="text-sm text-muted">Cik reizes skolēni atvēra tavu profilu</p></div>
    <?php if ($viewsChange !== null): ?><span class="tag <?= $viewsChange >= 0 ? 'tag-sage' : 'tag-coral' ?>"><?= icon($viewsChange >= 0 ? 'trending_up' : 'trending_down', 'text-[14px]') ?><?= ($viewsChange >= 0 ? '+' : '') . $viewsChange ?>%</span><?php endif ?>
  </div>
  <div class="relative h-56 mt-6" data-chart='<?= e(json_encode(array_map(fn ($r) => ['d' => $r['day'], 'v' => (int) $r['count']], $series))) ?>'></div>
</section>

<div class="grid lg:grid-cols-[1fr_380px] gap-6 mt-6">
  <section>
    <div class="flex items-center justify-between mb-3"><h2 class="font-serif text-h4 flex items-center gap-2"><?= icon('schedule', 'text-[22px]') ?>Tuvākās nodarbības</h2><a href="/panelis/rezervacijas" class="text-sm font-medium text-coral-dark hover:underline">Viss grafiks →</a></div>
    <div class="space-y-3">
      <?php foreach ($upcoming as $b): ?><?= $this->partial('booking-row', ['b' => $b, 'role' => 'tutor']) ?><?php endforeach ?>
      <?php if (!$upcoming): ?><p class="card p-6 text-body text-sm">Apstiprinātu nodarbību pagaidām nav.</p><?php endif ?>
    </div>
  </section>
  <section>
    <div class="flex items-center justify-between mb-3"><h2 class="font-serif text-h4 flex items-center gap-2"><?= icon('mark_email_unread', 'text-[22px]') ?>Jauni pieprasījumi</h2><?php if ($pendingCount): ?><span class="tag tag-coral"><?= $pendingCount ?> gaida</span><?php endif ?></div>
    <div class="space-y-3">
      <?php foreach ($pending as $b): ?>
        <div class="card p-5">
          <div class="flex items-center gap-3">
            <?= avatar_html($b['student_avatar'], $b['student_name'], 'w-11 h-11') ?>
            <div class="flex-1 min-w-0"><p class="font-semibold"><?= e($b['student_name']) ?></p><p class="text-xs text-muted"><?= e($b['subject'] ?? '') ?> · <?= e(time_ago($b['created_at'])) ?></p></div>
          </div>
          <div class="flex flex-wrap gap-1.5 mt-3"><span class="tag tag-sand"><?= icon('event', 'text-[14px]') ?><?= e(lv_relative_day($b['starts_at']) . ', ' . date('H:i', strtotime($b['starts_at']))) ?></span><span class="tag tag-sage"><?= (int) $b['duration_min'] ?> min · <?= format_label($b['format']) ?></span></div>
          <?php if ($b['note']): ?><p class="text-sm text-body bg-sand-50 rounded-xl p-3 mt-3">„<?= e(str_limit($b['note'], 160)) ?>”</p><?php endif ?>
          <div class="grid grid-cols-2 gap-2 mt-4">
            <form method="post" action="/panelis/rezervacijas/<?= (int) $b['id'] ?>/apstiprinat"><?= csrf_field() ?><button class="btn btn-sm btn-accent w-full"><?= icon('check', 'text-[18px]') ?>Pieņemt</button></form>
            <form method="post" action="/panelis/rezervacijas/<?= (int) $b['id'] ?>/noraidit" data-confirm="Noraidīt šo rezervāciju?"><?= csrf_field() ?><button class="btn btn-sm btn-soft w-full">Noraidīt</button></form>
          </div>
        </div>
      <?php endforeach ?>
      <?php if (!$pending): ?><p class="card p-6 text-body text-sm">Jaunu rezervāciju pieprasījumu nav.</p><?php endif ?>
      <?php if ($matching): ?>
        <div class="card p-5">
          <p class="font-semibold text-sm flex items-center gap-2"><?= icon('assignment', 'text-[18px] text-sage') ?>Skolēnu pieprasījumi tavos priekšmetos</p>
          <ul class="mt-3 divide-y divide-sand">
            <?php foreach ($matching as $r): ?><li class="py-2.5"><a href="/pieprasijumi/<?= (int) $r['id'] ?>" class="text-sm font-medium hover:text-coral line-clamp-1"><?= e($r['title']) ?></a><p class="text-xs text-muted"><?= e($r['subject']) ?> · <?= e(time_ago($r['created_at'])) ?></p></li><?php endforeach ?>
          </ul>
        </div>
      <?php endif ?>
    </div>
  </section>
</div>

<section class="mt-8">
  <div class="flex items-center justify-between mb-3"><h2 class="font-serif text-h4">Tavi sludinājumi</h2><a href="/panelis/sludinajumi" class="text-sm font-medium hover:text-coral">Pārvaldīt →</a></div>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php foreach ($listings as $l): ?>
      <div class="card p-5 <?= $l['status'] !== 'active' ? 'opacity-70' : '' ?>">
        <div class="flex items-start justify-between gap-2"><p class="text-xl font-semibold"><?= money($l['price_60']) ?><span class="text-sm text-muted font-normal"> / st.</span></p><span class="tag <?= $l['status'] === 'active' ? 'tag-sage' : 'tag-sand' ?>"><?= $l['status'] === 'active' ? 'Aktīvs' : 'Apturēts' ?></span></div>
        <p class="font-serif text-lg font-semibold mt-2"><?= e($l['subject']) ?></p>
        <p class="text-sm text-muted"><?= e($l['levels'] ?: 'Līmeņi nav norādīti') ?></p>
        <p class="text-xs text-muted mt-3 flex items-center gap-1"><?= icon('visibility', 'text-[15px]') ?><?= number_format((int) $l['views_count'], 0, ',', ' ') ?> skatījumi</p>
      </div>
    <?php endforeach ?>
    <a href="/panelis/sludinajums/2" class="card border-dashed p-5 flex flex-col items-center justify-center text-center text-muted hover:text-ink hover:border-ink/30 transition min-h-[150px]"><?= icon('add_circle', 'text-[30px]') ?><span class="text-sm font-medium mt-2">Pievienot priekšmetu</span></a>
  </div>
</section>
