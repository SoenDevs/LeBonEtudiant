<?php
$errors = [];
$etudiant = new Models\Etudiant();

try {
	$etudiant->setId($_SESSION['user']['etudiant_id']);
} catch (Exception $e) {
	$errors['global'] = $e->getMessage();
}

$fiche = $etudiant->getById();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	try {
		$etudiant->setStatut($_POST['statut']);
	} catch (Exception $e) {
		$errors['statut'] = $e->getMessage();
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
		$etudiant->setEmailPublic(isset($_POST['email_public']));
	} catch (Exception $e) {
		$errors['email_public'] = $e->getMessage();
	}

	try {
		$etudiant->setPrenom($fiche['prenom']);
	} catch (Exception $e) {
		$errors['prenom'] = $e->getMessage();
	}

	try {
		$etudiant->setNom($fiche['nom']);
	} catch (Exception $e) {
		$errors['nom'] = $e->getMessage();
	}

	try {
		$etudiant->setEmail($fiche['email'] ?? '');
	} catch (Exception $e) {
		$errors['email'] = $e->getMessage();
	}

	try {
		$etudiant->setNiveau($fiche['niveau']);
	} catch (Exception $e) {
		$errors['niveau'] = $e->getMessage();
	}

	$photo = $fiche['photo'] ?? '';
	if ($_FILES['photo']['error'] === 0) {
		$infos = getimagesize($_FILES['photo']['tmp_name']);
		if ($infos) {
			$photo = 'img/etudiants/' . uniqid() . image_type_to_extension($infos[2]);
			move_uploaded_file($_FILES['photo']['tmp_name'], 'assets/' . $photo);
		} else {
			$errors['photo'] = 'Le fichier doit être une image.';
		}
	}

	try {
		$etudiant->setPhoto($photo);
	} catch (Exception $e) {
		$errors['photo'] = $e->getMessage();
	}

	$competences = $_POST['competences'] ?? [];
	if (trim($_POST['nouvelle_competence']) !== '') {
		$competence = new Models\Competence();
		try {
			$competence->setNom($_POST['nouvelle_competence']);
		} catch (Exception $e) {
			$errors['competences'] = $e->getMessage();
		}

		if (!isset($errors['competences'])) {
			try {
				$competences[] = $competence->findOrCreate();
			} catch (Exception $e) {
				$errors['competences'] = $e->getMessage();
			}
		}
	}

	try {
		$etudiant->setCompetences($competences);
	} catch (Exception $e) {
		$errors['competences'] = $e->getMessage();
	}

	$logiciels = $_POST['logiciels'] ?? [];
	if (trim($_POST['nouveau_logiciel']) !== '') {
		$logiciel = new Models\Logiciel();
		try {
			$logiciel->setNom($_POST['nouveau_logiciel']);
		} catch (Exception $e) {
			$errors['logiciels'] = $e->getMessage();
		}

		if (!isset($errors['logiciels'])) {
			try {
				$logiciels[] = $logiciel->findOrCreate();
			} catch (Exception $e) {
				$errors['logiciels'] = $e->getMessage();
			}
		}
	}

	try {
		$etudiant->setLogiciels($logiciels);
	} catch (Exception $e) {
		$errors['logiciels'] = $e->getMessage();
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
			$errors['competences'] = $e->getMessage();
		}

		try {
			$etudiant->updateLogiciels();
		} catch (Exception $e) {
			$errors['logiciels'] = $e->getMessage();
		}
	}

	if (!$errors) {
		$_SESSION['success'] = 'Profil enregistré.';
		redirectTo('/etudiant');
	}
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

$specialite = new Models\Specialite();
$competence = new Models\Competence();
$logiciel = new Models\Logiciel();

render('profil', false, [
	'fiche' => $fiche,
	'moi' => true,
	'errors' => $errors,
	'projets' => $projets,
	'specialites' => $specialite->getAll(),
	'competences' => $competence->getAll(),
	'logiciels' => $logiciel->getAll(),
	'mesCompetences' => $mesCompetences,
	'mesLogiciels' => $mesLogiciels,
]);
