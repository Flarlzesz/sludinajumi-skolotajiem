<script type="module" src="<?= asset('js/ui.js') ?>"></script>
<?php foreach ($scripts as $s): ?>
<script type="module" src="<?= asset("js/$s.js") ?>"></script>
<?php endforeach ?>
