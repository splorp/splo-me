<?php include('stubs/header.php'); ?>
<p>
	<input type="text" id="url" value="<?php echo htmlspecialchars($new_url); ?>" readonly="readonly" />
	→ <strong><?php echo htmlspecialchars($url); ?></strong>
</p>
<p>
	<a href="http://twitter.com/?status=<?php echo urlencode($new_url); ?>">Tweet</a>
</p>
<?php include('stubs/footer.php'); ?>