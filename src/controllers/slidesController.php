<?php
$unAn = time() + 365 * 24 * 3600;

if (isset($_POST['oui']) || isset($_POST['non'])) {
	$id = $_POST['id'];
	setcookie("vu[$id]", 1, $unAn, '/');
	if (isset($_POST['oui'])) {
		setcookie("garde[$id]", 1, $unAn, '/');
	}
	redirectTo('/slides');
}

if (isset($_POST['coeur'])) {
	$id = $_POST['id'];
	if (isset($_COOKIE['garde'][$id])) {
		setcookie("garde[$id]", '', time() - 3600, '/');
	} else {
		setcookie("garde[$id]", 1, $unAn, '/');
	}
	redirectTo("/profil?id=$id");
}

// Retirer une personne de l'historique
if (isset($_POST['retirer'])) {
	$id = $_POST['id'];
	setcookie("garde[$id]", '', time() - 3600, '/');
	redirectTo('/slides?historique' . (isset($_GET['tout']) ? '&tout' : '') . '#historique');
}

if (isset($_POST['recommencer'])) {
	foreach ($_COOKIE['vu'] ?? [] as $id => $valeur) {
		setcookie("vu[$id]", '', time() - 3600, '/');
	}
	redirectTo('/slides');
}

$etudiantModel = new Models\Etudiant();
$restants = [];
$gardes = [];

foreach ($etudiantModel->getAll() as $etudiant) {
	if (!isset($_COOKIE['vu'][$etudiant['id']])) {
		$restants[] = $etudiant;
	}
	if (isset($_COOKIE['garde'][$etudiant['id']])) {
		$gardes[] = $etudiant;
	}
}

shuffle($restants);

render('slides', false, [
	'historique' => isset($_GET['historique']),
	'tout' => isset($_GET['tout']),
	'carte' => $restants[0] ?? null,
	'gardes' => $gardes,
]);
