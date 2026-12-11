<?php ob_start() ?>

<?php
render('Profil', true, [
	'title' => 'Profil',
	'css' => 'profil',
	'content' => ob_get_clean(),
]);
?>