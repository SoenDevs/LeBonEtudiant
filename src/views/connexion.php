<?php ob_start() ?>

<section class="page petite">
	<h1 class="bricolage-grotesque">Connexion</h1>

	<form class="cadre form manrope" method="post" action="/connexion">
		<span class="erreur"><?= $errors['global'] ?? '' ?></span>

		<label>Email
			<input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
			<span class="erreur"><?= $errors['email'] ?? '' ?></span>
		</label>

		<label>Mot de passe
			<input type="password" name="mot_de_passe" required>
			<span class="erreur"><?= $errors['mot_de_passe'] ?? '' ?></span>
		</label>

		<button class="btn btn-rose" type="submit">Se connecter</button>
	</form>
</section>

<?php
render('default', true, [
	'title' => 'Connexion',
	'css' => ['espace'],
	'content' => ob_get_clean(),
]);
?>
