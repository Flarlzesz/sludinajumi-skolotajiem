<?php /** @var App\Core\View $this */ $this->title = 'Izlase'; $favIds = array_map(fn ($t) => (int) $t['id'], $tutors); ?>
<h1 class="font-serif text-[2rem] md:text-h1">Izlase</h1>
<p class="text-body mt-1">Skolotāji, kurus esi saglabājis.</p>
<div class="mt-8">
  <?php if ($tutors): ?>
    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5"><?php foreach ($tutors as $t): ?><?= $this->partial('tutor-card', ['t' => $t, 'favIds' => $favIds]) ?><?php endforeach ?></div>
  <?php else: ?>
    <?= $this->partial('empty-state', ['icon' => 'favorite', 'title' => 'Izlase ir tukša', 'text' => 'Spied ♥ uz skolotāja kartītes, lai to saglabātu šeit.', 'action' => 'Meklēt skolotājus', 'actionUrl' => '/skolotaji']) ?>
  <?php endif ?>
</div>
