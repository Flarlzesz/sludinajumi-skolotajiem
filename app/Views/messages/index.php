<?php
/** @var App\Core\View $this @var array $conversations @var ?array $active */
$this->title = 'Ziņas';
$this->script('chat');
$me = (int) auth()['id'];
$listFirstOnMobile ??= false;
$lastDay = null;
?>
<div class="-mx-5 md:-mx-8 -my-8 md:h-[calc(100vh-64px)] grid md:grid-cols-[320px_1fr] xl:grid-cols-[320px_1fr_300px] bg-white md:border-t border-sand">
  <!-- Sarunu saraksts -->
  <section class="border-r border-sand flex flex-col min-h-0 <?= $active && !$listFirstOnMobile ? 'hidden md:flex' : '' ?>">
    <div class="p-5 border-b border-sand">
      <div class="flex items-center justify-between"><h1 class="font-serif text-h3">Ziņas</h1><?php $unreadTotal = array_sum(array_column($conversations, 'unread')); if ($unreadTotal): ?><span class="tag tag-sage"><?= $unreadTotal ?> jaunas</span><?php endif ?></div>
      <div class="grid grid-cols-2 gap-1 p-1 rounded-full bg-sand-100 mt-4 text-[13px] font-medium">
        <a href="/panelis/zinas?saraksts=1" class="text-center h-8 leading-8 rounded-full <?= $filter === 'all' ? 'bg-white shadow-card' : 'text-muted' ?>">Visas</a>
        <a href="/panelis/zinas?filtrs=neizlasitas" class="text-center h-8 leading-8 rounded-full <?= $filter === 'unread' ? 'bg-white shadow-card' : 'text-muted' ?>">Neizlasītās</a>
      </div>
    </div>
    <ul class="flex-1 overflow-y-auto p-2" data-conversations>
      <?php foreach ($conversations as $c): $on = $active && (int) $active['id'] === (int) $c['id']; ?>
        <li>
          <a href="/panelis/zinas/<?= (int) $c['id'] ?>" class="flex items-center gap-3 p-3 rounded-xl transition <?= $on ? 'bg-sand-50 shadow-card' : 'hover:bg-sand-50' ?>">
            <?= avatar_html($c['other_avatar'], $c['other_name'], 'w-12 h-12') ?>
            <span class="flex-1 min-w-0">
              <span class="flex items-center justify-between gap-2"><span class="font-semibold text-[15px] truncate"><?= e($c['other_name']) ?></span><span class="text-[11px] text-muted shrink-0"><?= e(lv_relative_day($c['last_message_at']) === 'Šodien' ? date('H:i', strtotime($c['last_message_at'])) : lv_relative_day($c['last_message_at'])) ?></span></span>
              <span class="flex items-center gap-2"><span class="text-[13px] truncate <?= $c['unread'] ? 'text-ink font-medium' : 'text-muted' ?>"><?= (int) $c['last_sender'] === $me ? 'Tu: ' : '' ?><?= e($c['last_body']) ?></span><?php if ($c['unread']): ?><span class="w-2.5 h-2.5 rounded-full bg-coral shrink-0"></span><?php endif ?></span>
            </span>
          </a>
        </li>
      <?php endforeach ?>
      <?php if (!$conversations): ?><li class="p-6 text-center text-sm text-muted"><?= icon('forum', 'text-[36px] block mx-auto mb-2 text-sand-300') ?>Sarunu vēl nav.<br><a href="/skolotaji" class="link">Atrodi skolotāju</a> un uzraksti viņam.</li><?php endif ?>
    </ul>
  </section>

  <?php if ($active): ?>
    <!-- Sarakste -->
    <section class="flex flex-col min-h-[70vh] md:min-h-0 bg-[radial-gradient(#ECE6DC_1px,transparent_1px)] [background-size:18px_18px] bg-cream <?= $listFirstOnMobile ? 'hidden md:flex' : '' ?>">
      <header class="flex items-center gap-3 px-4 sm:px-6 h-[68px] bg-white border-b border-sand shrink-0">
        <a href="/panelis/zinas?saraksts=1" class="md:hidden btn btn-icon btn-sm hover:bg-sand-50" aria-label="Atpakaļ"><?= icon('arrow_back') ?></a>
        <?= avatar_html($active['other_avatar'], $active['other_name'], 'w-10 h-10') ?>
        <div class="min-w-0 flex-1">
          <p class="font-semibold truncate"><?= e($active['other_name']) ?></p>
          <p class="text-xs text-muted"><?= $active['other_role'] === 'tutor' ? 'Skolotājs' : 'Skolēns' ?><?= $active['other_seen'] && strtotime($active['other_seen']) > time() - 600 ? ' · <span class="text-sage-dark">tiešsaistē</span>' : '' ?></p>
        </div>
        <?php if ($active['other_role'] === 'tutor'): ?><a href="/skolotajs/<?= e($active['tutor_slug']) ?>#rezervet" class="btn btn-sm btn-accent"><?= icon('event_available', 'text-[18px]') ?><span class="hidden sm:inline">Rezervēt</span></a><?php endif ?>
      </header>
      <div class="flex-1 overflow-y-auto px-4 sm:px-6 py-4" data-thread data-poll-url="/api/zinas/<?= (int) $active['id'] ?>">
        <?php foreach ($messages as $m):
            $d = date('Y-m-d', strtotime($m['created_at']));
            if ($d !== $lastDay): $lastDay = $d; ?>
              <div class="flex justify-center my-4"><span class="text-[11px] font-medium text-muted bg-white/80 rounded-full px-3 py-1"><?= e(lv_relative_day($d)) ?><?= lv_relative_day($d) === 'Šodien' || lv_relative_day($d) === 'Vakar' ? ', ' . lv_date($d) : '' ?></span></div>
            <?php endif ?>
          <?= $this->partial('../messages/_message', ['m' => $m, 'me' => $me]) ?>
        <?php endforeach ?>
        <div id="beigas"></div>
      </div>
      <form method="post" action="/panelis/zinas/<?= (int) $active['id'] ?>" class="p-3 sm:p-4 bg-white border-t border-sand flex items-end gap-2 shrink-0" data-chat-form>
        <?= csrf_field() ?>
        <textarea name="body" rows="1" required maxlength="2000" class="input min-h-[48px] max-h-40 py-3 resize-none rounded-3xl" placeholder="Raksti ziņu <?= e(first_name($active['other_name'])) ?>…" data-autogrow></textarea>
        <button class="btn btn-accent btn-icon w-12 h-12 shrink-0" aria-label="Sūtīt"><?= icon('send', 'text-[20px]') ?></button>
      </form>
    </section>

    <!-- Labais panelis -->
    <aside class="hidden xl:block border-l border-sand p-6 overflow-y-auto bg-cream">
      <div class="text-center">
        <?= avatar_html($active['other_avatar'], $active['other_name'], 'w-24 h-24 mx-auto ring-4 ring-white shadow-card', 'text-3xl') ?>
        <p class="font-serif text-xl font-semibold mt-3"><?= e($active['other_name']) ?></p>
        <p class="text-sm text-muted"><?= $active['other_role'] === 'tutor' ? 'Skolotājs' : 'Skolēns' ?></p>
        <?php if ($active['other_role'] === 'tutor'): ?><a href="/skolotajs/<?= e($active['tutor_slug']) ?>" class="btn btn-sm btn-ghost bg-white mt-3">Skatīt profilu</a><?php endif ?>
      </div>
      <div class="card p-4 mt-6">
        <p class="text-xs font-semibold uppercase tracking-wider text-muted">Nākamā nodarbība</p>
        <?php if ($nextLesson): ?>
          <div class="flex items-center gap-3 mt-3">
            <span class="w-12 h-12 rounded-xl bg-ink text-white flex flex-col items-center justify-center leading-none"><span class="text-[10px] uppercase"><?= LV_MONTHS_SHORT[(int) date('n', strtotime($nextLesson['starts_at']))] ?></span><span class="font-semibold text-lg"><?= date('j', strtotime($nextLesson['starts_at'])) ?></span></span>
            <div><p class="font-semibold text-sm"><?= e(lv_relative_day($nextLesson['starts_at'])) ?>, <?= date('H:i', strtotime($nextLesson['starts_at'])) ?></p><p class="text-xs text-muted"><?= e($nextLesson['subject'] ?? '') ?> · <?= format_label($nextLesson['format']) ?></p></div>
          </div>
          <a href="/panelis/rezervacijas/<?= (int) $nextLesson['id'] ?>/kalendars.ics" class="btn btn-sm btn-soft w-full mt-4"><?= icon('calendar_add_on', 'text-[18px]') ?>Pievienot kalendāram</a>
        <?php else: ?>
          <p class="text-sm text-body mt-2">Nav ieplānotu nodarbību.</p>
        <?php endif ?>
      </div>
      <p class="text-xs text-muted mt-6 flex gap-2"><?= icon('shield', 'text-[16px] shrink-0') ?>Nekad nesūti paroles vai bankas datus ziņās. Ja kaut kas šķiet aizdomīgi — ziņo mums.</p>
    </aside>
  <?php else: ?>
    <section class="hidden md:flex items-center justify-center text-center p-10 xl:col-span-2">
      <div><?= icon('forum', 'text-[56px] text-sand-300') ?><p class="font-serif text-h4 mt-3">Izvēlies sarunu</p></div>
    </section>
  <?php endif ?>
</div>
