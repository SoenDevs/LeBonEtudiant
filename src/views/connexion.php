<?php ob_start() ?>

<section class="page">
	<h1 class="page__title bricolage-grotesque">Connexion</h1>

	<form class="card form manrope" method="post" action="/connexion">
		<?= erreur($errors, 'global') ?>

		<label class="field">Email
			<input type="email" name="email" autocomplete="username" value="<?= e($valeurs['email'] ?? '') ?>" required>
			<?= erreur($errors, 'email') ?>
		</label>

		<label class="field">Mot de passe
			<input type="password" name="mot_de_passe" autocomplete="current-password" required>
			<?= erreur($errors, 'mot_de_passe') ?>
		</label>

		<button class="btn btn--primary" type="submit">Se connecter</button>
	</form>
</section>

<?php
render('default', true, [
	'title' => 'Connexion',
	'css' => 'connexion',
	'content' => ob_get_clean(),
]);
?>
