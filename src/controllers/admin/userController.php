<?php
$errors = [];
$action = $_POST['action'] ?? '';

if ($action === 'creer') {
	$user = new Models\Utilisateur();
	$etudiant = new Models\Etudiant();

	remplir($etudiant, [
		'prenom' => 'setPrenom',
		'nom' => 'setNom',
		'email' => 'setEmail',
		'niveau' => 'setNiveau',
		'contrat' => 'setContrat',
		'specialite_id' => 'setSpecialiteId',
	], $errors);

	try {
		$user->setEmail($_POST['email'] ?? '');
		if ($user->emailExists()) throw new Exception('Un compte existe déjà avec cet email.');
	} catch (Exception $e) {
		$errors['email'] = $e->getMessage();
	}

	if (!$errors) {
		try {
			$etudiant->add();
			$mdp = genererMotDePasse();
			$user->setMotDePasse($mdp);
			$user->setEtudiantId($etudiant->getId());
			try {
				$user->add();
			} catch (Exception $e) {
				$etudiant->delete();
				throw $e;
			}
			flash('succes', 'Compte créé.', ['email' => $_POST['email'], 'mdp' => $mdp]);
			redirectTo('/admin/user');
		} catch (Exception $e) {
			$errors['global'] = "L'enregistrement a échoué : " . $e->getMessage();
		}
	}
}

if ($action === 'reinitialiser') {
	try {
		$user = new Models\Utilisateur();
		$user->setId($_POST['id'] ?? '');
		$mdp = genererMotDePasse();
		$user->setMotDePasse($mdp);
		$user->updateMotDePasse();
		flash('succes', 'Mot de passe réinitialisé.', ['email' => $_POST['email'] ?? '', 'mdp' => $mdp]);
	} catch (Exception $e) {
		flash('erreur', $e->getMessage());
	}
	redirectTo('/admin/user');
}

if ($action === 'supprimer') {
	try {
		$etudiant = new Models\Etudiant();
		$etudiant->setId($_POST['etudiant_id'] ?? '');
		$etudiant->delete();
		flash('succes', 'Étudiant supprimé.');
	} catch (Exception $e) {
		flash('erreur', $e->getMessage());
	}
	redirectTo('/admin/user');
}

render('admin/user', false, [
	'users' => (new Models\Utilisateur())->getAll(),
	'specialites' => (new Models\Specialite())->getAll(),
	'errors' => $errors,
	'valeurs' => $errors ? $_POST : [],
]);
