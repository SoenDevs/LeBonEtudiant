<?php
$errors = [];
$etudiant = new Models\Etudiant();
$user = new Models\Utilisateur();

try {
	$etudiant->setId($_GET['id'] ?? '');
} catch (Exception $e) {
	$_SESSION['error'] = $e->getMessage();
	redirectTo('/admin/user');
}

$fiche = $etudiant->getById();
if (!$fiche) {
	$_SESSION['error'] = "Cet étudiant n'existe pas.";
	redirectTo('/admin/user');
}

try {
	$user->setEtudiantId($fiche['id']);
} catch (Exception $e) {
	$_SESSION['error'] = $e->getMessage();
	redirectTo('/admin/user');
}

$compte = $user->getByEtudiantId();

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
	} catch (Exception $e) {
		$errors['email'] = $e->getMessage();
	}

	try {
		$etudiant->setEmail($_POST['email']);
	} catch (Exception $e) {
		$errors['email'] = $e->getMessage();
	}

	if ($_POST['email'] !== $compte['email'] && $user->emailExists()) {
		$errors['email'] = 'Un compte existe déjà avec cet email.';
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

	try {
		$etudiant->setPhoto($fiche['photo'] ?? '');
	} catch (Exception $e) {
		$errors['global'] = $e->getMessage();
	}

	try {
		$etudiant->setEmailPublic($fiche['email_public']);
	} catch (Exception $e) {
		$errors['global'] = $e->getMessage();
	}

	try {
		$user->setId($compte['id']);
	} catch (Exception $e) {
		$errors['global'] = $e->getMessage();
	}

	if (!$errors) {
		try {
			$etudiant->update();
		} catch (Exception $e) {
			$errors['global'] = $e->getMessage();
		}

		try {
			$etudiant->updateCompetences();
		} catch (Exception $e) {
			$errors['global'] = $e->getMessage();
		}

		try {
			$etudiant->updateLogiciels();
		} catch (Exception $e) {
			$errors['global'] = $e->getMessage();
		}

		try {
			$user->update();
		} catch (Exception $e) {
			$errors['global'] = $e->getMessage();
		}
	}

	if (!$errors) {
		$_SESSION['success'] = 'Fiche enregistrée.';
		redirectTo('/admin/user');
	}
}

$form = $fiche;
$form['email'] = $compte['email'];
if ($_POST) {
	$form = $_POST;
}

$mesCompetences = [];
foreach ($etudiant->getCompetences() as $c) {
	$mesCompetences[$c['id']] = $c['nom'];
}

$mesLogiciels = [];
foreach ($etudiant->getLogiciels() as $l) {
	$mesLogiciels[$l['id']] = $l['nom'];
}

$specialite = new Models\Specialite();
$competence = new Models\Competence();
$logiciel = new Models\Logiciel();

render('admin/membre', false, [
	'etudiant' => $form,
	'id' => $fiche['id'],
	'errors' => $errors,
	'specialites' => $specialite->getAll(),
	'competences' => $competence->getAll(),
	'logiciels' => $logiciel->getAll(),
	'mesCompetences' => $mesCompetences,
	'mesLogiciels' => $mesLogiciels,
]);
