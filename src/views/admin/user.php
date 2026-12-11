<?php ob_start() ?>

<section class="admin">
	<a class="admin__back manrope" href="/admin">← Retour</a>
	<h1 class="bricolage-grotesque">Utilisateurs</h1>

	<?php if ($flash) { ?>
		<div class="admin__flash admin__flash--<?= $flash['type'] ?> manrope">
			<p><?= htmlspecialchars($flash['texte']) ?></p>
			<?php if (!empty($flash['mdp'])) { ?>
				<p>Login : <strong><?= htmlspecialchars($flash['email']) ?></strong></p>
				<p>Mot de passe temporaire : <code class="admin__mdp"><?= htmlspecialchars($flash['mdp']) ?></code></p>
				<p class="admin__hint">Notez-le maintenant : il ne sera plus affiché.</p>
			<?php } ?>
		</div>
	<?php } ?>

	<details class="admin__panel manrope" <?= $errors ? 'open' : '' ?>>
		<summary>+ Ajouter un étudiant</summary>

		<form class="admin__form" method="post" action="/admin/user">
			<input type="hidden" name="action" value="creer">

			<?php if (isset($errors['global'])) { ?>
				<p class="admin__error admin__form-full"><?= htmlspecialchars($errors['global']) ?></p>
			<?php } ?>

			<label>Prénom
				<input type="text" name="prenom" maxlength="50" value="<?= htmlspecialchars($old['prenom'] ?? '') ?>" class="<?= isset($errors['prenom']) ? 'is-invalid' : '' ?>" required>
				<?php if (isset($errors['prenom'])) { ?>
					<span class="admin__error"><?= htmlspecialchars($errors['prenom']) ?></span>
				<?php } ?>
			</label>
			<label>Nom
				<input type="text" name="nom" maxlength="50" value="<?= htmlspecialchars($old['nom'] ?? '') ?>" class="<?= isset($errors['nom']) ? 'is-invalid' : '' ?>" required>
				<?php if (isset($errors['nom'])) { ?>
					<span class="admin__error"><?= htmlspecialchars($errors['nom']) ?></span>
				<?php } ?>
			</label>
			<label class="admin__form-full">Email (sert aussi de login)
				<input type="email" name="email" maxlength="150" autocomplete="off" value="<?= htmlspecialchars($old['email'] ?? '') ?>" class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>" required>
				<?php if (isset($errors['email'])) { ?>
					<span class="admin__error"><?= htmlspecialchars($errors['email']) ?></span>
				<?php } ?>
			</label>
			<label>Niveau
				<select name="niveau" class="<?= isset($errors['niveau']) ? 'is-invalid' : '' ?>" required>
					<?php foreach (['B1', 'B2'] as $n) { ?>
						<option value="<?= $n ?>" <?= ($old['niveau'] ?? '') === $n ? 'selected' : '' ?>><?= $n ?></option>
					<?php } ?>
				</select>
				<?php if (isset($errors['niveau'])) { ?>
					<span class="admin__error"><?= htmlspecialchars($errors['niveau']) ?></span>
				<?php } ?>
			</label>
			<label>Contrat
				<select name="contrat" class="<?= isset($errors['contrat']) ? 'is-invalid' : '' ?>" required>
					<?php foreach (['stage' => 'Stage', 'alternance' => 'Alternance'] as $val => $label) { ?>
						<option value="<?= $val ?>" <?= ($old['contrat'] ?? '') === $val ? 'selected' : '' ?>><?= $label ?></option>
					<?php } ?>
				</select>
				<?php if (isset($errors['contrat'])) { ?>
					<span class="admin__error"><?= htmlspecialchars($errors['contrat']) ?></span>
				<?php } ?>
			</label>
			<label class="admin__form-full">Spécialité
				<select name="specialite_id" class="<?= isset($errors['specialite_id']) ? 'is-invalid' : '' ?>" required>
					<?php foreach ($specialites as $s) { ?>
						<option value="<?= $s['id'] ?>" <?= ($old['specialite_id'] ?? '') == $s['id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['nom']) ?></option>
					<?php } ?>
				</select>
				<?php if (isset($errors['specialite_id'])) { ?>
					<span class="admin__error"><?= htmlspecialchars($errors['specialite_id']) ?></span>
				<?php } ?>
			</label>

			<button class="admin__btn admin__btn--primary admin__form-full" type="submit">Créer le compte</button>
		</form>
	</details>

	<ul class="admin__list manrope">
		<?php foreach ($users as $u) { ?>
			<li class="admin__item">
				<div class="admin__item-infos">
					<p class="admin__item-name"><?= htmlspecialchars(trim(($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? ''))) ?: '—' ?></p>
					<p class="admin__item-email"><?= htmlspecialchars($u['email']) ?></p>
				</div>

				<span class="admin__role admin__role--<?= $u['role'] ?>"><?= $u['role'] ?></span>

				<div class="admin__item-actions">
					<form method="post" action="/admin/user" onsubmit="return confirm('Générer un nouveau mot de passe temporaire ?')">
						<input type="hidden" name="action" value="reinitialiser">
						<input type="hidden" name="id" value="<?= $u['id'] ?>">
						<input type="hidden" name="email" value="<?= htmlspecialchars($u['email']) ?>">
						<button class="admin__btn" type="submit">Réinitialiser</button>
					</form>

					<?php if ($u['role'] === 'etudiant' && $u['etudiant_id']) { ?>
						<form method="post" action="/admin/user" onsubmit="return confirm('Supprimer cet étudiant et son compte ? Action définitive.')">
							<input type="hidden" name="action" value="supprimer">
							<input type="hidden" name="etudiant_id" value="<?= $u['etudiant_id'] ?>">
							<button class="admin__btn admin__btn--danger" type="submit">Supprimer</button>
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
