<?php
session_start();
require 'utils/utils.php';
require 'utils/splAutoload.php';

$segments = array_values(array_filter(explode('/', $_SERVER['REDIRECT_URL'])));
$dossier = $segments[0] ?? 'index';

if (in_array($dossier, ['admin', 'etudiant'])) {
	$role = $_SESSION['user']['role'] ?? null;
	if (!$role) redirectTo('/connexion');
	if ($role !== $dossier) redirectTo('/' . $role);

	$controlleur = "controllers/$dossier/" . ($segments[1] ?? 'index') . 'Controller.php';
} else {
	$controlleur = "controllers/{$dossier}Controller.php";
}

if (file_exists($controlleur)) {
	require $controlleur;
} else {
	require 'views/404.php';
}
