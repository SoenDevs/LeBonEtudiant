<?php ob_start() ?>

<?php
render('default', true, [
	'title' => 'Cv teck',
	'css' => 'cvteck',
	'content' => ob_get_clean(),
]);
?>