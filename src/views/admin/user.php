<?php ob_start() ?>

<section class="page">
	<div class="page__top manrope">
		<a class="link" href="/admin">← Administration</a>
	</div>

	<h1 class="page__title bricolage-grotesque">Utilisateurs</h1>

	<details class="panel manrope" <?= $errors ? 'open' : '' ?>>
		<summary>Ajouter un étudiant</summary>

		<form class="form" method="post" action="/admin/user">
			<input type="hidden" name="action" value="creer">
			<span class="error"><?= $errors['global'] ?? '' ?></span>

			<label class="field">Prénom
				<input type="text" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required>
				<span class="error"><?= $errors['prenom'] ?? '' ?></span>
			</label>

			<label class="field">Nom
				<input type="text" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>
				<span class="error"><?= $errors['nom'] ?? '' ?></span>
			</label>

			<label class="field field--full">Email (login)
				<input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
				<span class="error"><?= $errors['email'] ?? '' ?></span>
			</label>

			<label class="field">Niveau
				<select name="niveau">
					<option>B1</option>
					<option>B2</option>
				</select>
			</label>

			<label class="field">Contrat
				<select name="contrat">
					<option>stage</option>
					<option>alternance</option>
				</select>
			</label>

			<label class="field field--full">Spécialité
				<select name="specialite_id">
					<?php foreach ($specialites as $s) { ?>
						<option value="<?= $s['id'] ?>"><?= $s['nom'] ?></option>
					<?php } ?>
				</select>
			</label>

			<button class="btn btn--primary field--full" type="submit">Créer le compte</button>
		</form>
	</details>

	<ul class="users manrope">
		<?php foreach ($users as $u) { ?>
			<li class="user">
				<p class="user__name"><?= htmlspecialchars("{$u['prenom']} {$u['nom']}") ?></p>
				<p class="user__email"><?= htmlspecialchars($u['email']) ?></p>
				<span class="badge badge--<?= $u['role'] ?>"><?= $u['role'] ?></span>

				<form class="user__actions" method="post" action="/admin/user">
					<input type="hidden" name="id" value="<?= $u['id'] ?>">
					<input type="hidden" name="email" value="<?= htmlspecialchars($u['email']) ?>">
					<input type="hidden" name="etudiant_id" value="<?= $u['etudiant_id'] ?>">

					<?php if ($u['etudiant_id']) { ?>
						<a class="btn" href="/admin/membre?id=<?= $u['etudiant_id'] ?>">Modifier</a>
					<?php } ?>
					<button class="btn" name="action" value="reinitialiser" onclick="return confirm('Générer un nouveau mot de passe ?')">Réinitialiser</button>
					<?php if ($u['etudiant_id']) { ?>
						<button class="btn btn--danger" name="action" value="supprimer" onclick="return confirm('Supprimer cet étudiant ?')">Supprimer</button>
					<?php } ?>
				</form>
			</li>
		<?php } ?>
	</ul>
</section>

<?php
render('default', true, [
	'title' => 'Utilisateurs',
	'css' => 'admin/admin',
	'content' => ob_get_clean(),
]);
?>
