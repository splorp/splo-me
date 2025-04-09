<?php snippet('header') ?>

<main>
	<h1><?php echo $page->title()->html() ?></h1>
	<?php echo $page->text()->kirbytext() ?>

	<table>
		<tr>
			<th>Index</th>
			<th>Short</th>
			<th>Original</th>
		</tr>
	<?php foreach($pages->filterBy('template', 'link')->sortBy('url_index') as $link) :
			$dec = $link->url_index();
			$hexatrig = base_convert($dec, 10, 36); ?>
		<tr>
			<td><?php echo $dec ?></td>
			<td><a href="<?php echo url() . '/' . $hexatrig; ?>"><?php echo url() . '/' . $hexatrig; ?></a></td>
			<td><a href="<?php echo $link->url_long()->escape() ?>"><?php echo $link->url_long()->escape()->short(55) ?></a></td>
		</tr>
	<?php endforeach ?>
	</table>

</main>

<?php snippet('footer') ?>
