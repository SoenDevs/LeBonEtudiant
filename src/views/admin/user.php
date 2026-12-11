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
			<?= erreur($errors, 'global') ?>

			<label class="field">Prénom
				<input type="text" name="prenom" maxlength="50" value="<?= e($valeurs['prenom'] ?? '') ?>" required>
				<?= erreur($errors, 'prenom') ?>
			</label>

			<label class="field">Nom
				<input type="text" name="nom" maxlength="50" value="<?= e($valeurs['nom'] ?? '') ?>" required>
				<?= erreur($errors, 'nom') ?>
			</label>

			<label class="field field--full">Email (sert aussi de login)
				<input type="email" name="email" maxlength="150" autocomplete="off" value="<?= e($valeurs['email'] ?? '') ?>" required>
				<?= erreur($errors, 'email') ?>
			</label>

			<label class="field">Niveau
				<select name="niveau" required>
					<?php foreach (['B1', 'B2'] as $n) { ?>
						<option value="<?= $n ?>" <?= ($valeurs['niveau'] ?? '') === $n ? 'selected' : '' ?>><?= $n ?></option>
					<?php } ?>
				</select>
				<?= erreur($errors, 'niveau') ?>
			</label>

			<label class="field">Contrat
				<select name="contrat" required>
					<?php foreach (['stage' => 'Stage', 'alternance' => 'Alternance'] as $val => $label) { ?>
						<option value="<?= $val ?>" <?= ($valeurs['contrat'] ?? '') === $val ? 'selected' : '' ?>><?= $label ?></option>
					<?php } ?>
				</select>
				<?= erreur($errors, 'contrat') ?>
			</label>

			<label class="field field--full">Spécialité
				<select name="specialite_id" required>
					<?php foreach ($specialites as $s) { ?>
						<option value="<?= $s['id'] ?>" <?= ($valeurs['specialite_id'] ?? '') == $s['id'] ? 'selected' : '' ?>><?= e($s['nom']) ?></option>
					<?php } ?>
				</select>
				<?= erreur($errors, 'specialite_id') ?>
			</label>

			<button class="btn btn--primary field--full" type="submit">Créer le compte</button>
		</form>
	</details>

	<ul class="users manrope">
		<?php foreach ($users as $u) { ?>
			<li class="user">
				<div class="user__infos">
					<p class="user__name"><?= e(trim("{$u['prenom']} {$u['nom']}")) ?: '—' ?></p>
					<p class="user__email"><?= e($u['email']) ?></p>
				</div>

				<span class="badge badge--<?= $u['role'] ?>"><?= $u['role'] ?></span>

				<div class="user__actions">
					<?php if ($u['etudiant_id']) { ?>
						<a class="btn" href="/admin/membre?id=<?= $u['etudiant_id'] ?>">Modifier</a>
					<?php } ?>

					<form method="post" action="/admin/user" onsubmit="return confirm('Générer un nouveau mot de passe temporaire ?')">
						<input type="hidden" name="action" value="reinitialiser">
						<input type="hidden" name="id" value="<?= $u['id'] ?>">
						<input type="hidden" name="email" value="<?= e($u['email']) ?>">
						<button class="btn" type="submit">Réinitialiser</button>
					</form>

					<?php if ($u['etudiant_id']) { ?>
						<form method="post" action="/admin/user" onsubmit="return confirm('Supprimer cet étudiant et son compte ? Action définitive.')">
							<input type="hidden" name="action" value="supprimer">
							<input type="hidden" name="etudiant_id" value="<?= $u['etudiant_id'] ?>">
							<button class="btn btn--danger" type="submit">Supprimer</button>
						</form>
					<?php } ?>
				</div>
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
