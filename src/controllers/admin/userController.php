<?php
$errors = [];
$action = $_POST['action'] ?? '';

if ($action === 'creer') {
	$user = new Models\Utilisateur();
	$etudiant = new Models\Etudiant();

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

	if ($user->emailExists()) {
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

	if (!$errors) {
		try {
			$etudiant->add();
		} catch (Exception $e) {
			$errors['global'] = $e->getMessage();
		}
	}

	$mdp = genererMotDePasse();

	if (!$errors) {
		try {
			$user->setMotDePasse($mdp);
		} catch (Exception $e) {
			$errors['global'] = $e->getMessage();
		}

		try {
			$user->setEtudiantId($etudiant->getId());
		} catch (Exception $e) {
			$errors['global'] = $e->getMessage();
		}
	}

	if (!$errors) {
		try {
			$user->add();
		} catch (Exception $e) {
			$errors['global'] = $e->getMessage();
		}
	}

	if (!$errors) {
		$_SESSION['success'] = "Compte créé. Login : {$_POST['email']} / Mot de passe : $mdp";
		redirectTo('/admin/user');
	}
}

if ($action === 'reinitialiser') {
	$user = new Models\Utilisateur();
	$mdp = genererMotDePasse();

	try {
		$user->setId($_POST['id']);
	} catch (Exception $e) {
		$_SESSION['error'] = $e->getMessage();
	}

	try {
		$user->setMotDePasse($mdp);
	} catch (Exception $e) {
		$_SESSION['error'] = $e->getMessage();
	}

	try {
		$user->updateMotDePasse();
		$_SESSION['success'] = "Mot de passe réinitialisé. Login : {$_POST['email']} / Mot de passe : $mdp";
	} catch (Exception $e) {
		$_SESSION['error'] = $e->getMessage();
	}
	redirectTo('/admin/user');
}

if ($action === 'supprimer') {
	$etudiant = new Models\Etudiant();

	try {
		$etudiant->setId($_POST['etudiant_id']);
	} catch (Exception $e) {
		$_SESSION['error'] = $e->getMessage();
	}

	try {
		$etudiant->delete();
		$_SESSION['success'] = 'Étudiant supprimé.';
	} catch (Exception $e) {
		$_SESSION['error'] = $e->getMessage();
	}
	redirectTo('/admin/user');
}

$user = new Models\Utilisateur();
$specialite = new Models\Specialite();

render('admin/user', false, [
	'users' => $user->getAll(),
	'specialites' => $specialite->getAll(),
	'errors' => $errors,
]);
