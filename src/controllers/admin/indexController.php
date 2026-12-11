<?php

$user = new Models\Utilisateur();

render('admin/index', false, [
	'nbUsers' => count($user->getAll()),
]);
