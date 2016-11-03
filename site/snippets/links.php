	<table>
		<tr>
			<th>Index</th>
			<th>Short</th>
			<th>URL</th>
		</tr>
	<?php foreach($pages->filterBy('template', 'link')->sortBy('url_index') as $link) :
			$dec = $link->url_index();
			$hexatrig = base_convert($dec, 10, 36); ?>
		<tr>
			<td><?php echo $dec ?></td>
			<td><?php echo $hexatrig; ?></td>
			<td><a href="<?php echo $link->url_long()->escape() ?>"><?php echo $link->url_long()->escape()->short(55) ?></a></td>
		</tr>
	<?php endforeach ?>
	</table>
