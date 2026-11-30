<?php /** @var array $m @var int $me */ ?>
<?php if ($m['kind'] === 'system'): ?>
  <div class="flex justify-center my-3" data-msg="<?= (int) $m['id'] ?>"><p class="text-xs text-body bg-white border border-sand rounded-full px-3.5 py-1.5 max-w-[90%] text-center"><?= e($m['body']) ?> <span class="text-muted">· <?= date('H:i', strtotime($m['created_at'])) ?></span></p></div>
<?php else: $mine = (int) $m['sender_id'] === $me; ?>
  <div class="flex <?= $mine ? 'justify-end' : 'justify-start' ?> my-1.5" data-msg="<?= (int) $m['id'] ?>">
    <div class="max-w-[80%] sm:max-w-[70%]">
      <div class="px-4 py-2.5 text-[15px] leading-relaxed whitespace-pre-line break-words <?= $mine ? 'bg-ink text-white rounded-2xl rounded-br-md' : 'bg-white border border-sand rounded-2xl rounded-bl-md' ?>"><?= e($m['body']) ?></div>
      <p class="text-[11px] text-muted mt-1 <?= $mine ? 'text-right' : '' ?>"><?= date('H:i', strtotime($m['created_at'])) ?><?php if ($mine): ?> <?= icon($m['read_at'] ? 'done_all' : 'done', 'text-[14px] align-middle ' . ($m['read_at'] ? 'text-sage' : '')) ?><?php endif ?></p>
    </div>
  </div>
<?php endif ?>
