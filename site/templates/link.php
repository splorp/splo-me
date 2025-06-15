<?php $leap = $page->url_long()->escape() ?>
<?php $code = $page->http_code()->toInt() ?>
<?php go($leap, $code) ?>
