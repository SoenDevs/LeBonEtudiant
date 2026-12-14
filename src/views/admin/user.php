<?php ob_start() ?>

<section class="page">
	<a class="retour manrope" href="/admin">← Administration</a>
	<h1 class="bricolage-grotesque">Utilisateurs</h1>

	<details class="cadre manrope" <?= $errors ? 'open' : '' ?>>
		<summary>Ajouter un étudiant</summary>

		<form class="form" method="post" action="/admin/user">
			<input type="hidden" name="action" value="creer">
			<span class="erreur"><?= $errors['global'] ?? '' ?></span>

			<label>Prénom
				<input type="text" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required>
				<span class="erreur"><?= $errors['prenom'] ?? '' ?></span>
			</label>

			<label>Nom
				<input type="text" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>
				<span class="erreur"><?= $errors['nom'] ?? '' ?></span>
			</label>

			<label>Email (login)
				<input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
				<span class="erreur"><?= $errors['email'] ?? '' ?></span>
			</label>

			<label>Niveau
				<select name="niveau">
					<option>B1</option>
					<option>B2</option>
				</select>
			</label>

			<label>Contrat
				<select name="contrat">
					<option>stage</option>
					<option>alternance</option>
				</select>
			</label>

			<label>Spécialité
				<select name="specialite_id">
					<?php foreach ($specialites as $s) { ?>
						<option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nom']) ?></option>
					<?php } ?>
				</select>
			</label>

			<button class="btn btn-rose" type="submit">Créer le compte</button>
		</form>
	</details>

	<ul class="utilisateurs manrope">
		<?php foreach ($users as $u) { ?>
			<li>
				<?php if ($u['prenom']) { ?>
					<strong><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></strong>
				<?php } else { ?>
					<strong>Administrateur</strong>
				<?php } ?>
				<p><?= htmlspecialchars($u['email']) ?></p>
				<span class="badge badge-<?= $u['role'] ?>"><?= $u['role'] ?></span>

				<form class="actions" method="post" action="/admin/user">
					<input type="hidden" name="id" value="<?= $u['id'] ?>">
					<input type="hidden" name="email" value="<?= htmlspecialchars($u['email']) ?>">
					<input type="hidden" name="etudiant_id" value="<?= $u['etudiant_id'] ?>">

					<?php if ($u['etudiant_id']) { ?>
						<a class="btn" href="/admin/membre?id=<?= $u['etudiant_id'] ?>">Modifier</a>
					<?php } ?>
					<button class="btn" name="action" value="reinitialiser" onclick="return confirm('Générer un nouveau mot de passe ?')">Réinitialiser</button>
					<?php if ($u['etudiant_id']) { ?>
						<button class="btn btn-danger" name="action" value="supprimer" onclick="return confirm('Supprimer cet étudiant ?')">Supprimer</button>
					<?php } ?>
				</form>
			</li>
		<?php } ?>
	</ul>
</section>

<?php
render('default', true, [
	'title' => 'Utilisateurs',
	'css' => ['espace'],
	'content' => ob_get_clean(),
]);
?>
