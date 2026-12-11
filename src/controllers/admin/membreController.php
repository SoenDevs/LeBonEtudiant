<?php
$errors = [];
$etudiant = new Models\Etudiant();
$user = new Models\Utilisateur();

try {
	$etudiant->setId($_GET['id'] ?? '');
	$actuel = $etudiant->getById();
	if (!$actuel) throw new Exception("Cet étudiant n'existe pas.");
} catch (Exception $e) {
	flash('erreur', $e->getMessage());
	redirectTo('/admin/user');
}

$user->setEtudiantId($actuel['id']);
$compte = $user->getByEtudiantId();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$_POST += ['competences' => [], 'logiciels' => []];

	remplir($etudiant, [
		'prenom' => 'setPrenom',
		'nom' => 'setNom',
		'email' => 'setEmail',
		'niveau' => 'setNiveau',
		'contrat' => 'setContrat',
		'specialite_id' => 'setSpecialiteId',
		'statut' => 'setStatut',
		'accroche' => 'setAccroche',
		'portfolio_url' => 'setPortfolioUrl',
		'telephone' => 'setTelephone',
		'competences' => 'setCompetences',
		'logiciels' => 'setLogiciels',
	], $errors);

	try {
		$user->setEmail($_POST['email'] ?? '');
		if ($compte && $_POST['email'] !== $compte['email'] && $user->emailExists()) throw new Exception('Un compte existe déjà avec cet email.');
	} catch (Exception $e) {
		$errors['email'] = $e->getMessage();
	}

	if (!$errors) {
		try {
			$etudiant->setPhoto($actuel['photo'] ?? '');
			$etudiant->update();
			$etudiant->updateCompetences();
			$etudiant->updateLogiciels();
			if ($compte) {
				$user->setId($compte['id']);
				$user->update();
			}
			flash('succes', "Fiche de {$_POST['prenom']} {$_POST['nom']} enregistrée.");
			redirectTo('/admin/user');
		} catch (Exception $e) {
			$errors['global'] = "L'enregistrement a échoué : " . $e->getMessage();
		}
	}
}

render('admin/membre', false, [
	'etudiant' => $actuel,
	'valeurs' => $errors ? $_POST : ['email' => $compte['email'] ?? $actuel['email']] + $actuel,
	'errors' => $errors,
	'specialites' => (new Models\Specialite())->getAll(),
	'competences' => (new Models\Competence())->getAll(),
	'logiciels' => (new Models\Logiciel())->getAll(),
	'mesCompetences' => $errors ? array_map('intval', (array) $_POST['competences']) : ids($etudiant->getCompetences()),
	'mesLogiciels' => $errors ? array_map('intval', (array) $_POST['logiciels']) : ids($etudiant->getLogiciels()),
]);
