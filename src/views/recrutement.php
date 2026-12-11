<?php ob_start() ?>

<?php
render('default', true, [
	'title' => 'Recrutement',
	'css' => 'recrutement',
	'content' => ob_get_clean(),
]);
?>