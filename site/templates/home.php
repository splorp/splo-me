<?php snippet('header') ?>

<?php
	$l = $pages->filterBy('template', 'link')->count();
	$p = str_replace('_$lnk', $l, $page->text());
?>

<main class="main" role="main">
	<div class="text">
		<h1><?php echo $page->title()->html() ?></h1>
		<?php echo kirbytext($p) ?>
	</div>
</main>

<?php snippet('footer') ?>