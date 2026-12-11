<?php ob_start() ?>

<?php
render('default', true, [
	'title' => 'Profil',
	'css' => 'profil',
	'content' => ob_get_clean(),
]);
?>