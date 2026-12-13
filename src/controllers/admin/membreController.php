<?php
$errors = [];
$etudiant = new Models\Etudiant();
$user = new Models\Utilisateur();

try {
	$etudiant->setId($_GET['id'] ?? '');
	$fiche = $etudiant->getById();
	if (!$fiche) throw new Exception("Cet étudiant n'existe pas.");
	$user->setEtudiantId($fiche['id']);
	$compte = $user->getByEtudiantId();
} catch (Exception $e) {
	$_SESSION['flash'] = ['type' => 'erreur', 'texte' => $e->getMessage()];
	redirectTo('/admin/user');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	try {
		$etudiant->setPrenom($_POST['prenom']);
	} catch (Exception $e) {
		$errors['prenom'] = $e->getMessage();
	}

	try {
		$etudiant->setNom($_POST['nom']);
	} catch (Exception $e) {
		$errors['nom'] = $e->getMessage();
	}

	try {
		$user->setEmail($_POST['email']);
		$etudiant->setEmail($_POST['email']);
		if ($_POST['email'] !== $compte['email'] && $user->emailExists()) throw new Exception('Un compte existe déjà avec cet email.');
	} catch (Exception $e) {
		$errors['email'] = $e->getMessage();
	}

	try {
		$etudiant->setNiveau($_POST['niveau']);
	} catch (Exception $e) {
		$errors['niveau'] = $e->getMessage();
	}

	try {
		$etudiant->setContrat($_POST['contrat']);
	} catch (Exception $e) {
		$errors['contrat'] = $e->getMessage();
	}

	try {
		$etudiant->setSpecialiteId($_POST['specialite_id']);
	} catch (Exception $e) {
		$errors['specialite_id'] = $e->getMessage();
	}

	try {
		$etudiant->setStatut($_POST['statut']);
	} catch (Exception $e) {
		$errors['statut'] = $e->getMessage();
	}

	try {
		$etudiant->setAccroche($_POST['accroche']);
	} catch (Exception $e) {
		$errors['accroche'] = $e->getMessage();
	}

	try {
		$etudiant->setPortfolioUrl($_POST['portfolio_url']);
	} catch (Exception $e) {
		$errors['portfolio_url'] = $e->getMessage();
	}

	try {
		$etudiant->setTelephone($_POST['telephone']);
	} catch (Exception $e) {
		$errors['telephone'] = $e->getMessage();
	}

	try {
		$etudiant->setCompetences($_POST['competences'] ?? []);
	} catch (Exception $e) {
		$errors['competences'] = $e->getMessage();
	}

	try {
		$etudiant->setLogiciels($_POST['logiciels'] ?? []);
	} catch (Exception $e) {
		$errors['logiciels'] = $e->getMessage();
	}

	if (!$errors) {
		try {
			$etudiant->setPhoto($fiche['photo'] ?? '');
			$etudiant->update();
			$etudiant->updateCompetences();
			$etudiant->updateLogiciels();
			$user->setId($compte['id']);
			$user->update();
			$_SESSION['flash'] = ['type' => 'succes', 'texte' => 'Fiche enregistrée.'];
			redirectTo('/admin/user');
		} catch (Exception $e) {
			$errors['global'] = $e->getMessage();
		}
	}
}

$specialite = new Models\Specialite();
$competence = new Models\Competence();
$logiciel = new Models\Logiciel();

render('admin/membre', false, [
	'etudiant' => $_POST + ['email' => $compte['email']] + $fiche,
	'id' => $fiche['id'],
	'errors' => $errors,
	'specialites' => $specialite->getAll(),
	'competences' => $competence->getAll(),
	'logiciels' => $logiciel->getAll(),
	'mesCompetences' => $_POST ? ($_POST['competences'] ?? []) : array_column($etudiant->getCompetences(), 'id'),
	'mesLogiciels' => $_POST ? ($_POST['logiciels'] ?? []) : array_column($etudiant->getLogiciels(), 'id'),
]);
