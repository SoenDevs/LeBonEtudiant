<?php
if (isset($_SESSION['user'])) redirectTo('/' . $_SESSION['user']['role']);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$user = new Models\Utilisateur();
	remplir($user, ['email' => 'setEmail'], $errors);

	if (($_POST['mot_de_passe'] ?? '') === '') $errors['mot_de_passe'] = 'Le mot de passe est obligatoire.';

	if (!$errors) {
		$connecte = $user->login($_POST['mot_de_passe']);
		if ($connecte) {
			session_regenerate_id(true);
			$_SESSION['user'] = $connecte;
			redirectTo('/' . $connecte['role']);
		}
		$errors['global'] = 'Email ou mot de passe incorrect.';
	}
}

render('connexion', false, [
	'errors' => $errors,
	'valeurs' => $_POST,
]);
