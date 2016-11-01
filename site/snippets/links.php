<h2>Links</h2>

<ul>
<?php
	foreach($pages->invisible() as $link): ?>
	<li>
		<p><?php echo $link->short() ?></p>
		<p><?php echo $link->long() ?></p>
	</li>
<?php endforeach ?>
</ul>
