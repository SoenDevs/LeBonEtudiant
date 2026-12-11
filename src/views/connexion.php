<?php ob_start() ?>

<section class="page">
	<h1 class="page__title bricolage-grotesque">Connexion</h1>

	<form class="card form manrope" method="post" action="/connexion">
		<span class="error"><?= $errors['global'] ?? '' ?></span>

		<label class="field">Email
			<input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
			<span class="error"><?= $errors['email'] ?? '' ?></span>
		</label>

		<label class="field">Mot de passe
			<input type="password" name="mot_de_passe" required>
			<span class="error"><?= $errors['mot_de_passe'] ?? '' ?></span>
		</label>

		<button class="btn" type="submit">Se connecter</button>
	</form>
</section>

<?php
render('default', true, [
	'title' => 'Connexion',
	'css' => 'connexion',
	'content' => ob_get_clean(),
]);
?>
