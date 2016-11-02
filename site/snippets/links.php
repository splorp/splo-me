<table>
	<tr>
		<th>Index</th>
		<th>Short</th>
		<th>URL</th>
	</tr>
<?php
	foreach($pages->invisible()->sortBy('url_index') as $link):
	if($link->content()->has('url_index')) : $dec = $link->url_index(); $hexatrig = base_convert($dec, 10, 36); ?>
	<tr>
		<td><?php echo $dec ?></td>
		<td><?php echo $hexatrig; ?></td>
		<td><a href="<?php echo $link->url_long()->escape() ?>"><?php echo $link->url_long()->escape()->short(55) ?></a></td>
	</tr>
	<?php endif ?>
<?php endforeach ?>
</table>
