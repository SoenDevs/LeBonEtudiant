<?php
if (isset($_POST['type'])) {
	if ($_POST['type'] === 'competence') {
		$item = new Models\Competence();
	} else {
		$item = new Models\Logiciel();
	}

	$erreur = '';

	if (isset($_POST['ajouter'])) {
		try {
			$item->setNom($_POST['nom']);
		} catch (Exception $e) {
			$erreur = $e->getMessage();
		}

		if (!$erreur) {
			try {
				$item->findOrCreate();
			} catch (Exception $e) {
				$erreur = $e->getMessage();
			}
		}
	}

	if (isset($_POST['renommer'])) {
		try {
			$item->setId($_POST['id']);
		} catch (Exception $e) {
			$erreur = $e->getMessage();
		}

		try {
			$item->setNom($_POST['nom']);
		} catch (Exception $e) {
			$erreur = $e->getMessage();
		}

		if (!$erreur) {
			try {
				$item->update();
			} catch (Exception $e) {
				$erreur = $e->getMessage();
			}
		}
	}

	if (isset($_POST['supprimer'])) {
		try {
			$item->setId($_POST['id']);
		} catch (Exception $e) {
			$erreur = $e->getMessage();
		}

		if (!$erreur) {
			try {
				$item->delete();
			} catch (Exception $e) {
				$erreur = $e->getMessage();
			}
		}
	}

	if ($erreur) {
		$_SESSION['error'] = $erreur;
	} else {
		$_SESSION['success'] = 'Modification enregistrée.';
	}
	redirectTo('/admin/catalogue');
}

$competence = new Models\Competence();
$logiciel = new Models\Logiciel();

render('admin/catalogue', false, [
	'competences' => $competence->getAll(),
	'logiciels' => $logiciel->getAll(),
]);
