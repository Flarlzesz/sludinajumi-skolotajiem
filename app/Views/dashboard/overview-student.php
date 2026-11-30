<?php
/** @var App\Core\View $this */
$this->title = 'Pārskats';
$hour = (int) date('G');
$greet = $hour < 11 ? 'Labrīt' : ($hour < 18 ? 'Labdien' : 'Labvakar');
?>
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
  <div>
    <h1 class="font-serif text-[2rem] md:text-h1"><?= $greet ?>, <?= e(first_name($u['name'])) ?>! 👋</h1>
    <p class="text-body mt-1"><?= $upcoming ? 'Tava nākamā nodarbība: ' . e(lv_relative_day($upcoming[0]['starts_at'])) . ', ' . date('H:i', strtotime($upcoming[0]['starts_at'])) . '.' : 'Atrodi skolotāju un rezervē pirmo nodarbību.' ?></p>
  </div>
  <a href="/skolotaji" class="btn btn-accent"><?= icon('search', 'text-[18px]') ?>Meklēt skolotāju</a>
</div>

<?php foreach ($toReview as $b): ?>
  <div class="card p-5 mt-6 flex flex-col sm:flex-row sm:items-center gap-4 ring-2 ring-mustard/50">
    <?= avatar_html($b['tutor_avatar'], $b['tutor_name'], 'w-12 h-12') ?>
    <div class="flex-1"><p class="font-semibold">Kā gāja nodarbība ar <?= e(first_name($b['tutor_name'])) ?>?</p><p class="text-sm text-body"><?= e($b['subject'] ?? '') ?> · <?= e(lv_date($b['starts_at'])) ?> — tava atsauksme palīdzēs citiem skolēniem.</p></div>
    <a href="/panelis/rezervacijas#novertet-<?= (int) $b['id'] ?>" class="btn btn-primary btn-sm"><?= icon('star', 'text-[18px]') ?>Novērtēt</a>
  </div>
<?php endforeach ?>

<div class="grid lg:grid-cols-[1fr_360px] gap-6 mt-6">
  <div class="space-y-6">
    <section>
      <div class="flex items-center justify-between mb-3"><h2 class="font-serif text-h4">Tuvākās nodarbības</h2><a href="/panelis/rezervacijas" class="text-sm font-medium text-coral-dark hover:underline">Visas →</a></div>
      <div class="space-y-3">
        <?php foreach (array_merge($pending, $upcoming) as $b): ?><?= $this->partial('booking-row', ['b' => $b, 'role' => 'student']) ?><?php endforeach ?>
        <?php if (!$upcoming && !$pending): ?>
          <?= $this->partial('empty-state', ['icon' => 'event', 'title' => 'Nodarbību vēl nav', 'text' => 'Atrodi skolotāju un izvēlies brīvu laiku viņa profilā.', 'action' => 'Meklēt skolotāju', 'actionUrl' => '/skolotaji']) ?>
        <?php endif ?>
      </div>
    </section>
    <section>
      <div class="flex items-center justify-between mb-3"><h2 class="font-serif text-h4">Mani pieprasījumi</h2><a href="/pieprasijumi/jauns" class="text-sm font-medium hover:text-coral">+ Jauns</a></div>
      <div class="space-y-3">
        <?php foreach ($requests as $r): ?>
          <a href="/pieprasijumi/<?= (int) $r['id'] ?>" class="card card-hover p-4 flex items-center justify-between gap-3">
            <span class="min-w-0"><span class="block font-semibold truncate"><?= e($r['title']) ?></span><span class="block text-xs text-muted"><?= e($r['subject']) ?> · <?= e(time_ago($r['created_at'])) ?></span></span>
            <span class="tag <?= $r['offers_count'] ? 'tag-sage' : 'tag-sand' ?> shrink-0"><?= plural((int) $r['offers_count'], 'piedāvājumu', 'piedāvājums', 'piedāvājumi') ?></span>
          </a>
        <?php endforeach ?>
        <?php if (!$requests): ?><p class="card p-5 text-sm text-body">Neatradi īsto skolotāju? <a href="/pieprasijumi/jauns" class="link">Publicē pieprasījumu</a> — skolotāji paši tev uzrakstīs.</p><?php endif ?>
      </div>
    </section>
  </div>
  <div class="space-y-6">
    <section class="card p-5">
      <div class="flex items-center justify-between"><h2 class="font-serif text-h4">Ziņas</h2><a href="/panelis/zinas" class="text-sm hover:text-coral">Visas →</a></div>
      <ul class="mt-3 divide-y divide-sand">
        <?php foreach ($conversations as $c): ?>
          <li><a href="/panelis/zinas/<?= (int) $c['id'] ?>" class="flex items-center gap-3 py-3 hover:opacity-80">
            <?= avatar_html($c['other_avatar'], $c['other_name'], 'w-10 h-10') ?>
            <span class="flex-1 min-w-0"><span class="block text-sm font-semibold truncate"><?= e($c['other_name']) ?></span><span class="block text-xs text-muted truncate"><?= e($c['last_body']) ?></span></span>
            <?php if ($c['unread']): ?><span class="w-2.5 h-2.5 rounded-full bg-coral"></span><?php endif ?>
          </a></li>
        <?php endforeach ?>
        <?php if (!$conversations): ?><li class="py-3 text-sm text-muted">Sarunu vēl nav.</li><?php endif ?>
      </ul>
    </section>
    <section class="card p-5">
      <div class="flex items-center justify-between"><h2 class="font-serif text-h4">Izlase</h2><a href="/panelis/izlase" class="text-sm hover:text-coral">Visa →</a></div>
      <ul class="mt-3 space-y-3">
        <?php foreach ($favorites as $t): ?>
          <li><a href="/skolotajs/<?= e($t['slug']) ?>" class="flex items-center gap-3 hover:opacity-80">
            <span class="w-12 h-12 rounded-xl overflow-hidden shrink-0"><?= $this->partial('tutor-photo', ['t' => $t]) ?></span>
            <span class="min-w-0"><span class="block text-sm font-semibold"><?= e($t['name']) ?></span><span class="block text-xs text-muted"><?= e(implode(' · ', array_slice(array_column($t['subjects'], 'name'), 0, 2))) ?> · no <?= money($t['min_price']) ?></span></span>
          </a></li>
        <?php endforeach ?>
        <?php if (!$favorites): ?><li class="text-sm text-muted">Saglabā skolotājus ar ♥, lai tos vēlāk ātri atrastu.</li><?php endif ?>
      </ul>
    </section>
  </div>
</div>
