<?php
session_start();
require 'utils/utils.php';
require 'utils/splAutoload.php';

$path = $_SERVER['REDIRECT_URL'];


if ($path == '/') {
	require 'controllers/indexController.php';
} else {
	$segments = array_values(array_filter(explode('/', $path)));
	$espaces = ['admin', 'etudiant'];
	
	if ($segments[0] === 'admin') {
		if (empty($_SESSION['user'])) {
			redirectTo('/connexion');
			exit;
		}
		if ($_SESSION['user']['role'] !== 'admin') {
			redirectTo('/');
			exit;
		}
	}

	if (in_array($segments[0], $espaces)) {
		$page = $segments[1] ?? 'index';
		$controlleur = 'controllers/' . $segments[0] . '/' . $page . 'Controller.php';
	} else {
		$controlleur = 'controllers/' . $segments[0] . 'Controller.php';
	}
		
	if (file_exists($controlleur)) {
		require $controlleur;
	} else {
		require 'views/404.php';
	}
}
