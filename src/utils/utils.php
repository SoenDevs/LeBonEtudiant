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

// Enregistre l'image envoyée et renvoie son chemin (ou l'ancien si rien n'est envoyé)
function enregistrerImage($fichier, $dossier, $ancienne)
{
	if ($fichier['error'] === UPLOAD_ERR_NO_FILE) return $ancienne;
	if ($fichier['error'] === UPLOAD_ERR_INI_SIZE) throw new Exception("Votre image est trop lourde : " . (int) ini_get('upload_max_filesize') . " Mo maximum.");
	if ($fichier['error'] !== UPLOAD_ERR_OK) throw new Exception("Votre image n'a pas pu être envoyée, réessayez.");

	$infos = @getimagesize($fichier['tmp_name']);
	$formats = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF];
	if (!$infos || !in_array($infos[2], $formats)) {
		$format = strtoupper(pathinfo($fichier['name'], PATHINFO_EXTENSION));
		throw new Exception("Ce fichier ($format) n'est pas accepté : choisissez une image JPG, PNG, WebP ou GIF.");
	}

	$chemin = "img/$dossier/" . uniqid() . image_type_to_extension($infos[2]);
	if (!move_uploaded_file($fichier['tmp_name'], 'assets/' . $chemin)) throw new Exception("Votre image n'a pas pu être enregistrée sur le serveur.");

	return $chemin;
}
