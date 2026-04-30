<?php

/*

---------------------------------------
Kirby License
---------------------------------------

https://getkirby.com/license

*/

@include 'license.php';

/*

---------------------------------------
Kirby Configuration
---------------------------------------

https://getkirby.com/docs/reference/system/options

*/

return [
	'debug' => false,
	'content.uuid' => false,
	'cache' => [
		'pages' => [
			'active' => false
		]
	],
	'panel' => [
		'vue' => [
			'compiler' => false
		]
	],
];
