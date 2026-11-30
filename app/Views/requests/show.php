<?php
/** @var App\Core\View $this @var array $req */
use App\Models\StudentRequest;
use App\Models\Taxonomy;

$this->title = $req['title'];
$this->description = str_limit($req['body'], 150);
$user = auth();
?>
<section class="container max-w-4xl pt-8 pb-16">
  <a href="/pieprasijumi" class="inline-flex items-center gap-1 text-sm text-muted hover:text-ink"><?= icon('arrow_back', 'text-[18px]') ?>Visi pieprasījumi</a>

  <article class="card p-6 sm:p-10 mt-5">
    <div class="flex flex-wrap items-center gap-2">
      <span class="tag <?= str_replace('bg-', 'bg-', Taxonomy::colorClasses($req['color'])) ?>"><?= icon($req['icon'], 'text-[14px]') ?><?= e($req['subject']) ?></span>
      <?php if ($req['level']): ?><span class="tag tag-sand"><?= e($req['level']) ?></span><?php endif ?>
      <?php if ($req['tag']): ?><span class="tag tag-coral"><?= e($req['tag']) ?></span><?php endif ?>
      <?php if ($req['status'] === 'closed'): ?><span class="tag tag-sand"><?= icon('lock', 'text-[14px]') ?>Slēgts</span><?php endif ?>
    </div>
    <h1 class="font-serif text-[2rem] sm:text-h1 leading-tight mt-4"><?= e($req['title']) ?></h1>
    <p class="text-sm text-muted mt-2">Publicēja <?= e(short_name($req['student_name'])) ?> · <?= e(time_ago($req['created_at'])) ?></p>

    <div class="prose-m mt-6 text-[15.5px]"><?= paragraphs($req['body']) ?></div>

    <dl class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-8">
      <?php foreach ([
          ['devices', 'Formāts', StudentRequest::FORMATS[$req['format']] . ($req['city'] ? ' · ' . $req['city'] : '')],
          ['event_repeat', 'Biežums', $req['frequency'] ?: '—'],
          ['schedule', 'Laiks', $req['preferred_time'] ?: '—'],
          ['payments', 'Budžets', $req['budget_max'] ? 'līdz ' . money($req['budget_max']) . ' / st.' : 'Pēc vienošanās'],
      ] as [$ic, $label, $val]): ?>
        <div class="rounded-xl bg-sand-50 p-4"><dt class="flex items-center gap-1.5 text-xs text-muted"><?= icon($ic, 'text-[16px]') ?><?= $label ?></dt><dd class="font-semibold mt-1 text-sm"><?= e($val) ?></dd></div>
      <?php endforeach ?>
    </dl>
  </article>

  <?php if ($isOwner): ?>
    <section class="mt-8">
      <div class="flex items-center justify-between gap-3">
        <h2 class="font-serif text-h3">Piedāvājumi (<?= count($offers) ?>)</h2>
        <form method="post" action="/pieprasijumi/<?= (int) $req['id'] ?>/slegt"><?= csrf_field() ?><button class="btn btn-sm btn-ghost bg-white"><?= $req['status'] === 'open' ? icon('lock', 'text-[18px]') . 'Slēgt pieprasījumu' : icon('lock_open', 'text-[18px]') . 'Atvērt no jauna' ?></button></form>
      </div>
      <div class="mt-4 space-y-3">
        <?php foreach ($offers as $o): ?>
          <div class="card p-5 flex gap-4">
            <?= avatar_html($o['tutor_avatar'], $o['tutor_name'], 'w-12 h-12') ?>
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between gap-2 flex-wrap">
                <a href="/skolotajs/<?= e($o['tutor_slug']) ?>" class="font-semibold hover:text-coral"><?= e($o['tutor_name']) ?></a>
                <?php if ($o['reviews_count']): ?><span class="text-sm flex items-center gap-1"><?= icon('star', 'text-mustard text-[16px]', true) ?><?= rating($o['avg_rating']) ?> (<?= (int) $o['reviews_count'] ?>)</span><?php endif ?>
              </div>
              <p class="text-sm text-body mt-1"><?= nl2br(e($o['message'])) ?></p>
              <a href="/panelis/zinas" class="btn btn-sm btn-soft mt-3"><?= icon('chat_bubble', 'text-[16px]') ?>Atbildēt ziņās</a>
            </div>
          </div>
        <?php endforeach ?>
        <?php if (!$offers): ?><p class="text-body card p-6">Piedāvājumu vēl nav. Parasti skolotāji atsaucas dažu stundu laikā.</p><?php endif ?>
      </div>
    </section>
  <?php elseif ($req['status'] === 'open'): ?>
    <section class="card p-6 sm:p-8 mt-6">
      <?php if (!$user): ?>
        <h2 class="font-serif text-h4">Vēlies piedāvāt nodarbības?</h2>
        <p class="text-body mt-1">Ienāc kā skolotājs, lai atsauktos uz šo pieprasījumu.</p>
        <div class="flex gap-2 mt-4"><a href="/ienakt" class="btn btn-primary">Ienākt</a><a href="/registreties?loma=skolotajs" class="btn btn-ghost">Reģistrēties kā skolotājam</a></div>
      <?php elseif ($user['role'] === 'tutor'): ?>
        <?php if ($hasOffered): ?>
          <p class="flex items-center gap-2 font-medium"><?= icon('check_circle', 'text-sage', true) ?>Tu jau esi atsaucies. Sarakste turpinās sadaļā <a href="/panelis/zinas" class="link">Ziņas</a>.</p>
        <?php else: ?>
          <h2 class="font-serif text-h4">Piedāvāt nodarbības</h2>
          <form method="post" action="/pieprasijumi/<?= (int) $req['id'] ?>/piedavat" class="mt-4 space-y-3">
            <?= csrf_field() ?>
            <textarea name="message" rows="5" required minlength="20" maxlength="1500" class="input <?= error('message') ? 'input-error' : '' ?>" placeholder="Pastāsti, kā vari palīdzēt, kāda ir tava pieredze ar šo tēmu un kad tev būtu ērti sākt."><?= e(old('message')) ?></textarea>
            <?= field_error('message') ?>
            <button class="btn btn-accent"><?= icon('send', 'text-[18px]') ?>Nosūtīt piedāvājumu</button>
          </form>
        <?php endif ?>
      <?php else: ?>
        <p class="text-body">Atsaukties uz pieprasījumiem var skolotāju konti.</p>
      <?php endif ?>
    </section>
  <?php endif ?>
</section>
