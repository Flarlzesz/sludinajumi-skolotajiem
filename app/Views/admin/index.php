<?php /** @var App\Core\View $this */ $this->title = 'Administrācija'; ?>
<h1 class="font-serif text-[2rem] md:text-h1">Administrācija</h1>
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mt-6">
  <?php foreach ([['Skolēni', $stats['students'], 'group'], ['Aktīvi skolotāji', $stats['tutors'], 'co_present'], ['Melnraksti', $stats['drafts'], 'edit_note'], ['Rezervācijas (30 d.)', $stats['bookings30'], 'event'], ['Atvērti ziņojumi', $stats['reports'], 'flag']] as [$l, $v, $ic]): ?>
    <div class="card p-4"><p class="text-xs text-muted flex items-center gap-1"><?= icon($ic, 'text-[16px]') ?><?= $l ?></p><p class="font-serif text-2xl font-semibold mt-1"><?= (int) $v ?></p></div>
  <?php endforeach ?>
</div>

<div class="flex flex-wrap items-center gap-2 mt-8 border-b border-sand pb-3">
  <?php foreach (['skolotaji' => 'Skolotāji', 'atsauksmes' => 'Atsauksmes', 'zinojumi' => 'Ziņojumi'] as $k => $l): ?>
    <a href="/admin?cilne=<?= $k ?>" class="h-9 px-4 rounded-full text-sm font-medium inline-flex items-center <?= $tab === $k ? 'bg-ink text-white' : 'bg-white border border-sand' ?>"><?= $l ?></a>
  <?php endforeach ?>
  <?php if ($tab === 'skolotaji'): ?>
    <form class="ml-auto"><input type="hidden" name="cilne" value="skolotaji"><input name="q" value="<?= e($q) ?>" class="input h-9 rounded-full text-sm w-56" placeholder="Meklēt vārdu vai e-pastu"></form>
  <?php endif ?>
</div>

<div class="card mt-4 overflow-x-auto">
  <?php if ($tab === 'skolotaji'): ?>
    <table class="w-full text-sm min-w-[720px]">
      <thead class="text-left text-xs uppercase tracking-wider text-muted"><tr><th class="p-4">Skolotājs</th><th class="p-4">Statuss</th><th class="p-4">Vērtējums</th><th class="p-4">Pārbaudīts</th><th class="p-4">Izcelts</th></tr></thead>
      <tbody>
        <?php foreach ($tutors as $t): ?>
          <tr class="border-t border-sand">
            <td class="p-4"><div class="flex items-center gap-3"><?= avatar_html($t['avatar'], $t['name'], 'w-9 h-9') ?><div><a href="/skolotajs/<?= e($t['slug']) ?>" class="font-semibold hover:text-coral" target="_blank"><?= e($t['name']) ?></a><p class="text-xs text-muted"><?= e($t['email']) ?></p></div></div></td>
            <td class="p-4"><form method="post" action="/admin/skolotaji/<?= (int) $t['id'] ?>/statuss"><?= csrf_field() ?><button class="tag <?= ['active' => 'tag-sage', 'paused' => 'tag-sand', 'draft' => 'tag-mustard'][$t['status']] ?>" <?= $t['status'] === 'draft' ? 'disabled' : '' ?>><?= ['active' => 'Aktīvs', 'paused' => 'Apturēts', 'draft' => 'Melnraksts'][$t['status']] ?></button></form></td>
            <td class="p-4"><?= $t['reviews_count'] ? '★ ' . rating($t['avg_rating']) . ' (' . (int) $t['reviews_count'] . ')' : '—' ?></td>
            <?php foreach (['parbaudits' => 'is_verified', 'izcelts' => 'is_featured'] as $f => $col): ?>
              <td class="p-4"><form method="post" action="/admin/skolotaji/<?= (int) $t['id'] ?>/<?= $f ?>"><?= csrf_field() ?><button class="w-11 h-6 rounded-full relative transition <?= $t[$col] ? 'bg-sage' : 'bg-sand-300' ?>" aria-pressed="<?= $t[$col] ? 'true' : 'false' ?>" aria-label="<?= $f ?>"><span class="absolute top-0.5 w-5 h-5 rounded-full bg-white shadow transition-all <?= $t[$col] ? 'left-[22px]' : 'left-0.5' ?>"></span></button></form></td>
            <?php endforeach ?>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  <?php elseif ($tab === 'atsauksmes'): ?>
    <table class="w-full text-sm min-w-[720px]">
      <thead class="text-left text-xs uppercase tracking-wider text-muted"><tr><th class="p-4">Atsauksme</th><th class="p-4">Skolotājs</th><th class="p-4"></th></tr></thead>
      <tbody>
        <?php foreach ($reviews as $r): ?>
          <tr class="border-t border-sand <?= $r['is_hidden'] ? 'opacity-50' : '' ?>">
            <td class="p-4 max-w-md"><p><?= str_repeat('★', (int) $r['rating']) ?> <b><?= e(short_name($r['student_name'])) ?></b> · <span class="text-muted"><?= e(time_ago($r['created_at'])) ?></span></p><p class="text-body mt-1 line-clamp-2"><?= e($r['body']) ?></p></td>
            <td class="p-4"><?= e($r['tutor_name']) ?></td>
            <td class="p-4 text-right"><form method="post" action="/admin/atsauksmes/<?= (int) $r['id'] ?>/slept"><?= csrf_field() ?><button class="btn btn-sm btn-soft"><?= $r['is_hidden'] ? 'Rādīt' : 'Slēpt' ?></button></form></td>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  <?php else: ?>
    <table class="w-full text-sm min-w-[720px]">
      <thead class="text-left text-xs uppercase tracking-wider text-muted"><tr><th class="p-4">Ziņojums</th><th class="p-4">Par</th><th class="p-4"></th></tr></thead>
      <tbody>
        <?php foreach ($reports as $rp): ?>
          <tr class="border-t border-sand <?= $rp['status'] === 'resolved' ? 'opacity-50' : '' ?>">
            <td class="p-4 max-w-md"><p class="text-body"><?= e($rp['reason']) ?></p><p class="text-xs text-muted mt-1"><?= e($rp['reporter_name'] ?? 'Anonīms') ?> · <?= e(time_ago($rp['created_at'])) ?></p></td>
            <td class="p-4"><a href="/skolotajs/<?= e($rp['slug']) ?>" class="link" target="_blank"><?= e($rp['tutor_name']) ?></a></td>
            <td class="p-4 text-right"><?php if ($rp['status'] === 'open'): ?><form method="post" action="/admin/zinojumi/<?= (int) $rp['id'] ?>/atrisinat"><?= csrf_field() ?><button class="btn btn-sm btn-primary">Atrisināts</button></form><?php else: ?><span class="tag tag-sage">Atrisināts</span><?php endif ?></td>
          </tr>
        <?php endforeach ?>
        <?php if (!$reports): ?><tr><td class="p-6 text-muted" colspan="3">Ziņojumu nav. 🎉</td></tr><?php endif ?>
      </tbody>
    </table>
  <?php endif ?>
</div>
