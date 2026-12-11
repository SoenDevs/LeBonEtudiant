<?php ob_start() ?>

<?php
render('Profil', true, [
	'title' => 'Recrutement',
	'css' => 'recrutement',
	'content' => ob_get_clean(),
]);
?>