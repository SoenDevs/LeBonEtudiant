<?php
const STATUTS = [
	'disponible' => ['label' => 'Disponible', 'icone' => 'checkmark-circle'],
	'en_discussion' => ['label' => 'En discussion', 'icone' => 'chatbubble-ellipses'],
	'occupe' => ['label' => 'Occupé', 'icone' => 'close-circle'],
];

function redirectTo($path)
{
	header('Location: ' . $path);
	exit;
}

function render($path, $template = false, $data = [])
{
	extract($data);
	if ($template) {
		require "templates/$path.php";
	} else {
		require "views/$path.php";
	}
}

function genererMotDePasse()
{
	return bin2hex(random_bytes(5));
}
