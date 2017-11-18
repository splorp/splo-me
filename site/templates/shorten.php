<?php snippet('header') ?>

<?php
	$l = $pages->filterBy('template', 'link')->count();
	$p = str_replace('_$lnk', $l, $page->text());
?>

<main>
	<h1><?php echo $page->title()->html() ?></h1>
	<?php echo kirbytext($p) ?>

	<form id="commentform" method="post">
	<!-- show any message from the controller -->
	<?php if($message): ?>
		<div class="message">
			<?php echo $message; ?>
		</div>
	<?php endif ?>                            
	<!-- Show any alerts from the controller here -->
	<?php if($alert): ?>
		<div class="alert">
			<ul>
			<?php foreach($alert as $message): ?>
				<li><?php echo html($message) ?></li>
			<?php endforeach ?>
			</ul>
		</div>
	<?php endif ?>
		<lable for="url">Long URL:<br />
		<input type="url" id="url" name="url" placeholder="http://"></lable><br />
		<lable for="custom">Custom URL:<br />
		<input type="text" id="custom" name="custom" placeholder="Optional"></lable><br />
		<input type="submit" name="submit" value="Submit">
	</form>
</main>

<?php snippet('footer') ?>