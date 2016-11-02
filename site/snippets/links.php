<table>
	<tr>
		<th>Index</th>
		<th>Code</th>
		<th>URI</th>
	</tr>
<?php
	foreach($pages->invisible()->sortBy('indx') as $link):
	if($link->content()->has('indx')) : $dec = $link->indx(); $hexatrig = base_convert($dec, 10, 36); ?>
	<tr>
		<td><?php echo $dec ?></td>
		<td><?php echo $hexatrig; ?></td>
		<td><a href="<?php echo $link->long()->escape() ?>"><?php echo $link->long()->escape()->short(55) ?></a></td>
	</tr>
	<?php endif ?>
<?php endforeach ?>
</table>
