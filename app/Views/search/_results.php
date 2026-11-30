<?php
/** @var App\Core\View $this @var array $tutors @var App\Core\Paginator $paginator @var bool $mapView */
?>
<?php if (!$tutors): ?>
  <?= $this->partial('empty-state', [
      'icon' => 'person_search',
      'title' => 'Neviens skolotājs neatbilst filtriem',
      'text' => 'Pamēģini noņemt kādu filtru vai publicē pieprasījumu — skolotāji paši sazināsies ar tevi.',
      'action' => 'Publicēt pieprasījumu',
      'actionUrl' => '/pieprasijumi/jauns',
  ]) ?>
<?php else: ?>
  <div class="space-y-4">
    <?php foreach ($tutors as $i => $t): ?>
      <?= $this->partial('tutor-row', ['t' => $t, 'favIds' => $favIds]) ?>
      <?php if ($i === 2 && !$mapView && $paginator->clampedPage() === 1): ?>
        <aside class="rounded-card border border-sage/30 bg-sage-soft/70 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center gap-4">
          <span class="w-12 h-12 rounded-2xl bg-white text-sage-dark flex items-center justify-center shrink-0"><?= icon('edit_note', 'text-[26px]') ?></span>
          <div class="flex-1">
            <p class="font-serif text-lg font-semibold">Neatradi piemērotu skolotāju?</p>
            <p class="text-sm text-body mt-0.5">Publicē pieprasījumu — skolotāji sazināsies ar tevi paši.</p>
          </div>
          <a href="/pieprasijumi/jauns" class="btn btn-primary btn-sm shrink-0">Publicēt pieprasījumu</a>
        </aside>
      <?php endif ?>
    <?php endforeach ?>
  </div>
  <?php if (!$mapView): ?><?= $this->partial('pagination', ['p' => $paginator]) ?><?php endif ?>
<?php endif ?>
