<?php
const STATUTS = ['disponible' => 'Disponible', 'en_discussion' => 'En discussion', 'occupe' => 'Occupé'];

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
