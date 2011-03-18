<?php include('stubs/header.php'); ?>
<p>The Lessn’d URL is: <strong><?php echo htmlspecialchars($new_url); ?></strong><p>
<p><input type="text" id="url" value="<?php echo htmlspecialchars($new_url); ?>" /> → <strong><?php echo htmlspecialchars($url); ?></strong>
</p>
<p>
	<a href="http://twitter.com/?status=<?php echo urlencode($new_url); ?>">Tweet</a>
</p>
<?php include('stubs/footer.php'); ?>