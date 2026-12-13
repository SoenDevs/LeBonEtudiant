<?php
render('admin/index', false, [
	'nbUsers' => count((new Models\Utilisateur())->getAll()),
]);
