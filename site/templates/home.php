<?php snippet('header') ?>

<?php
	$l = $pages->filterBy('template', 'link')->count();
	$p = str_replace('_$lnk', $l, $page->text());
?>

<main>
	<h1><?php echo $page->title()->html() ?></h1>
	<?php echo kirbytext($p) ?>
</main>

<?php snippet('footer') ?>