<?php
/** @var App\Core\View $this */
$this->title = 'Sīkdatņu politika';
?>
<?= $this->partial('page-hero', ['eyebrow' => 'Juridiskā informācija', 'title' => 'Sīkdatņu politika', 'lead' => 'Pēdējās izmaiņas: ' . lv_date('2026-11-29', false, true)]) ?>
<section class="container max-w-3xl py-14 prose-m text-[15.5px]">
<p>Mācītava izmanto tikai vienu nepieciešamo sīkdatni <code>macitava_sid</code>, kas uztur tavu sesiju (piemēram, lai tu paliktu ielogojies). Bez tās vietne nevar darboties, tāpēc piekrišana nav nepieciešama.</p>
<p>Mēs neizmantojam reklāmas vai izsekošanas sīkdatnes. Kartes skatā attēli tiek ielādēti no OpenStreetMap serveriem, un iepazīšanās video — no YouTube privātuma režīmā (youtube-nocookie.com), tikai tad, kad tos atver.</p>
</section>
