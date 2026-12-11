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
		$etudiant->setEmail($_POST['email']);
		if ($user->emailExists()) throw new Exception('Un compte existe déjà avec cet email.');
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

	if (!$errors) {
		try {
			$etudiant->add();
			$mdp = genererMotDePasse();
			$user->setMotDePasse($mdp);
			$user->setEtudiantId($etudiant->getId());
			$user->add();
			$_SESSION['flash'] = ['type' => 'succes', 'texte' => 'Compte créé.', 'email' => $_POST['email'], 'mdp' => $mdp];
			redirectTo('/admin/user');
		} catch (Exception $e) {
			$errors['global'] = $e->getMessage();
		}
	}
}

if ($action === 'reinitialiser') {
	try {
		$user = new Models\Utilisateur();
		$user->setId($_POST['id']);
		$mdp = genererMotDePasse();
		$user->setMotDePasse($mdp);
		$user->updateMotDePasse();
		$_SESSION['flash'] = ['type' => 'succes', 'texte' => 'Mot de passe réinitialisé.', 'email' => $_POST['email'], 'mdp' => $mdp];
	} catch (Exception $e) {
		$_SESSION['flash'] = ['type' => 'erreur', 'texte' => $e->getMessage()];
	}
	redirectTo('/admin/user');
}

if ($action === 'supprimer') {
	try {
		$etudiant = new Models\Etudiant();
		$etudiant->setId($_POST['etudiant_id']);
		$etudiant->delete();
		$_SESSION['flash'] = ['type' => 'succes', 'texte' => 'Étudiant supprimé.'];
	} catch (Exception $e) {
		$_SESSION['flash'] = ['type' => 'erreur', 'texte' => $e->getMessage()];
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
