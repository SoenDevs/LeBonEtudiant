<?php ob_start() ?>

<section class="admin admin--connexion">
	<h1 class="bricolage-grotesque">Connexion</h1>

	<form class="admin__form admin__form--connexion manrope" method="post" action="/connexion">
		<?php if (isset($errors['global'])) { ?>
			<p class="admin__error"><?= htmlspecialchars($errors['global']) ?></p>
		<?php } ?>

		<label>Email
			<input type="email" name="email" autocomplete="username" value="<?= htmlspecialchars($old['email'] ?? '') ?>" class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>" required>
			<?php if (isset($errors['email'])) { ?>
				<span class="admin__error"><?= htmlspecialchars($errors['email']) ?></span>
			<?php } ?>
		</label>

		<label>Mot de passe
			<input type="password" name="mot_de_passe" autocomplete="current-password" class="<?= isset($errors['mot_de_passe']) ? 'is-invalid' : '' ?>" required>
			<?php if (isset($errors['mot_de_passe'])) { ?>
				<span class="admin__error"><?= htmlspecialchars($errors['mot_de_passe']) ?></span>
			<?php } ?>
		</label>

		<button class="admin__btn admin__btn--primary" type="submit">Se connecter</button>
	</form>
</section>

<?php
render('default', true, [
	'title' => 'Connexion',
	'css' => 'admin/admin',
	'content' => ob_get_clean(),
]);
?>
