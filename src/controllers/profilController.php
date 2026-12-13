<?php
$etudiant = new Models\Etudiant();

try {
	$etudiant->setId($_GET['id'] ?? '');
} catch (Exception $e) {
	require 'views/404.php';
	exit;
}

$fiche = $etudiant->getById();
if (!$fiche) {
	require 'views/404.php';
	exit;
}

if (isset($_SESSION['user']) && $_SESSION['user']['etudiant_id'] == $fiche['id']) {
	redirectTo('/etudiant');
}

$projets = [];
foreach ($etudiant->getProjets() as $p) {
	$projet = new Models\Projet();
	try {
		$projet->setId($p['id']);
	} catch (Exception $e) {
		continue;
	}
	$p['membres'] = $projet->getMembres();
	$projets[] = $p;
}

$mesCompetences = [];
foreach ($etudiant->getCompetences() as $c) {
	$mesCompetences[$c['id']] = $c['nom'];
}

$mesLogiciels = [];
foreach ($etudiant->getLogiciels() as $l) {
	$mesLogiciels[$l['id']] = $l['nom'];
}

render('profil', false, [
	'fiche' => $fiche,
	'moi' => false,
	'errors' => [],
	'garde' => isset($_COOKIE['garde'][$fiche['id']]),
	'projets' => $projets,
	'mesCompetences' => $mesCompetences,
	'mesLogiciels' => $mesLogiciels,
]);
