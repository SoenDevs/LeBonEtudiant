<?php ob_start() ?>

<?php
render('Profil', true, [
	'title' => 'Cv teck',
	'css' => 'cvteck',
	'content' => ob_get_clean(),
]);
?>