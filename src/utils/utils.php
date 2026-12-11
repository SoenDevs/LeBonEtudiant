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

function flash($type, $texte, $extra = [])
{
	$_SESSION['flash'] = ['type' => $type, 'texte' => $texte] + $extra;
}

function remplir($objet, $champs, &$errors)
{
	foreach ($champs as $champ => $setter) {
		try {
			$objet->$setter($_POST[$champ] ?? '');
		} catch (Exception $e) {
			$errors[$champ] = $e->getMessage();
		}
	}
}

function ids($liste)
{
	return array_map('intval', array_column($liste, 'id'));
}

function e($valeur)
{
	return htmlspecialchars($valeur ?? '');
}

function erreur($errors, $champ)
{
	return isset($errors[$champ]) ? '<span class="error">' . e($errors[$champ]) . '</span>' : '';
}
