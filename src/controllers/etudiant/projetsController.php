<?php
$errors = [];
$moi = $_SESSION['user']['etudiant_id'];

if (isset($_POST['enregistrer'])) {
	$projet = new Models\Projet();
	$image = '';

	if ($_POST['id'] !== '') {
		try {
			$projet->setId($_POST['id']);
		} catch (Exception $e) {
			$errors['global'] = $e->getMessage();
		}

		try {
			$projet->setEtudiantId($moi);
		} catch (Exception $e) {
			$errors['global'] = $e->getMessage();
		}

		if (!$projet->isMembre()) {
			$errors['global'] = 'Ce projet ne fait pas partie de vos projets.';
		} else {
			$image = $projet->getById()['image'];
		}
	}

	try {
		$projet->setTitre($_POST['titre']);
	} catch (Exception $e) {
		$errors['titre'] = $e->getMessage();
	}

	try {
		$projet->setGroupe($_POST['groupe']);
	} catch (Exception $e) {
		$errors['groupe'] = $e->getMessage();
	}

	try {
		$projet->setDateProjet($_POST['date_projet']);
	} catch (Exception $e) {
		$errors['date_projet'] = $e->getMessage();
	}

	try {
		$projet->setAccroche($_POST['accroche']);
	} catch (Exception $e) {
		$errors['accroche'] = $e->getMessage();
	}

	try {
		$projet->setLienPortfolio($_POST['lien_portfolio']);
	} catch (Exception $e) {
		$errors['lien_portfolio'] = $e->getMessage();
	}

	if ($_FILES['image']['error'] === 0) {
		$infos = getimagesize($_FILES['image']['tmp_name']);
		if ($infos) {
			$image = 'img/projets/' . uniqid() . image_type_to_extension($infos[2]);
			move_uploaded_file($_FILES['image']['tmp_name'], 'assets/' . $image);
		} else {
			$errors['image'] = 'Le fichier doit être une image.';
		}
	}

	try {
		$projet->setImage($image ?? '');
	} catch (Exception $e) {
		$errors['image'] = $e->getMessage();
	}

	if (!$errors) {
		if ($_POST['id'] !== '') {
			try {
				$projet->update();
			} catch (Exception $e) {
				$errors['global'] = $e->getMessage();
			}
		} else {
			try {
				$projet->add();
			} catch (Exception $e) {
				$errors['global'] = $e->getMessage();
			}
		}
	}

	if (!$errors) {
		$membres = $_POST['membres'] ?? [];
		$membres[$moi] = 1;

		foreach ($projet->getMembres() as $membre) {
			if (!isset($membres[$membre['id']])) {
				try {
					$projet->setEtudiantId($membre['id']);
				} catch (Exception $e) {
					$errors['global'] = $e->getMessage();
				}

				try {
					$projet->deleteMembre();
				} catch (Exception $e) {
					$errors['global'] = $e->getMessage();
				}
			}
		}

		foreach ($membres as $id => $coche) {
			try {
				$projet->setEtudiantId($id);
			} catch (Exception $e) {
				$errors['global'] = $e->getMessage();
			}

			try {
				$projet->addMembre();
			} catch (Exception $e) {
				$errors['global'] = $e->getMessage();
			}
		}
	}

	if (!$errors) {
		$_SESSION['success'] = 'Projet enregistré.';
		redirectTo('/etudiant/projets');
	}
}

if (isset($_POST['supprimer'])) {
	$projet = new Models\Projet();

	try {
		$projet->setId($_POST['id']);
	} catch (Exception $e) {
		$_SESSION['error'] = $e->getMessage();
	}

	try {
		$projet->setEtudiantId($moi);
	} catch (Exception $e) {
		$_SESSION['error'] = $e->getMessage();
	}

	if ($projet->isMembre()) {
		if (count($projet->getMembres()) > 1) {
			try {
				$projet->deleteMembre();
			} catch (Exception $e) {
				$_SESSION['error'] = $e->getMessage();
			}
		} else {
			try {
				$projet->delete();
			} catch (Exception $e) {
				$_SESSION['error'] = $e->getMessage();
			}
		}
		$_SESSION['success'] = 'Projet retiré.';
	}

	redirectTo('/etudiant/projets');
}

$etudiant = new Models\Etudiant();
try {
	$etudiant->setId($moi);
} catch (Exception $e) {
	$errors['global'] = $e->getMessage();
}

$recherche = $_GET['q'] ?? '';
$projets = [];
foreach ($etudiant->getProjets() as $p) {
	if (stripos($p['titre'], $recherche) === false) {
		continue;
	}

	$projet = new Models\Projet();
	try {
		$projet->setId($p['id']);
	} catch (Exception $e) {
		continue;
	}
	$p['membres'] = $projet->getMembres();
	$projets[] = $p;
}

$form = $_POST;
foreach ($projets as $p) {
	if ($p['id'] == ($_GET['modifier'] ?? '')) {
		$form = $p;
		$form['membres'] = [];
		foreach ($p['membres'] as $m) {
			$form['membres'][$m['id']] = 1;
		}
	}
}

render('etudiant/projets', false, [
	'projets' => $projets,
	'etudiants' => $etudiant->getAll(),
	'form' => $form,
	'errors' => $errors,
]);
