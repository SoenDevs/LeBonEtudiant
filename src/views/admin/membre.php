<?php ob_start() ?>

<section class="page">
	<a class="retour manrope" href="/admin/user">← Utilisateurs</a>
	<h1 class="bricolage-grotesque">Modifier un membre</h1>

	<form class="cadre form manrope" method="post" action="/admin/membre?id=<?= $id ?>">
		<span class="erreur"><?= $errors['global'] ?? '' ?></span>

		<label>Prénom
			<input type="text" name="prenom" value="<?= htmlspecialchars($etudiant['prenom']) ?>" required>
			<span class="erreur"><?= $errors['prenom'] ?? '' ?></span>
		</label>

		<label>Nom
			<input type="text" name="nom" value="<?= htmlspecialchars($etudiant['nom']) ?>" required>
			<span class="erreur"><?= $errors['nom'] ?? '' ?></span>
		</label>

		<label>Email (login)
			<input type="email" name="email" value="<?= htmlspecialchars($etudiant['email']) ?>" required>
			<span class="erreur"><?= $errors['email'] ?? '' ?></span>
		</label>

		<label>Classe
			<select name="niveau">
				<option <?= $etudiant['niveau'] === 'B1' ? 'selected' : '' ?>>B1</option>
				<option <?= $etudiant['niveau'] === 'B2' ? 'selected' : '' ?>>B2</option>
			</select>
			<span class="erreur"><?= $errors['niveau'] ?? '' ?></span>
		</label>

		<label>Contrat
			<select name="contrat">
				<option value="stage" <?= $etudiant['contrat'] === 'stage' ? 'selected' : '' ?>>Stage</option>
				<option value="alternance" <?= $etudiant['contrat'] === 'alternance' ? 'selected' : '' ?>>Alternance</option>
			</select>
			<span class="erreur"><?= $errors['contrat'] ?? '' ?></span>
		</label>

		<label>Spécialité
			<select name="specialite_id">
				<?php foreach ($specialites as $s) { ?>
					<option value="<?= $s['id'] ?>" <?= $etudiant['specialite_id'] == $s['id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['nom']) ?></option>
				<?php } ?>
			</select>
			<span class="erreur"><?= $errors['specialite_id'] ?? '' ?></span>
		</label>

		<label>Statut
			<select name="statut">
				<?php foreach (STATUTS as $valeur => $statut) { ?>
					<option value="<?= $valeur ?>" <?= $etudiant['statut'] === $valeur ? 'selected' : '' ?>><?= $statut['label'] ?></option>
				<?php } ?>
			</select>
			<span class="erreur"><?= $errors['statut'] ?? '' ?></span>
		</label>

		<label>Bio
			<textarea name="accroche" rows="3" maxlength="255"><?= htmlspecialchars($etudiant['accroche'] ?? '') ?></textarea>
			<span class="erreur"><?= $errors['accroche'] ?? '' ?></span>
		</label>

		<label>Portfolio
			<input type="url" name="portfolio_url" value="<?= htmlspecialchars($etudiant['portfolio_url'] ?? '') ?>">
			<span class="erreur"><?= $errors['portfolio_url'] ?? '' ?></span>
		</label>

		<label>Téléphone
			<input type="tel" name="telephone" value="<?= htmlspecialchars($etudiant['telephone'] ?? '') ?>">
			<span class="erreur"><?= $errors['telephone'] ?? '' ?></span>
		</label>

		<fieldset>
			<legend>Compétences</legend>
			<div class="chips">
				<?php foreach ($competences as $c) { ?>
					<label class="chip">
						<input type="checkbox" name="competences[]" value="<?= $c['id'] ?>" <?= isset($mesCompetences[$c['id']]) ? 'checked' : '' ?>>
						<span><?= htmlspecialchars($c['nom']) ?></span>
					</label>
				<?php } ?>
			</div>
		</fieldset>

		<fieldset>
			<legend>Logiciels</legend>
			<div class="chips">
				<?php foreach ($logiciels as $l) { ?>
					<label class="chip">
						<input type="checkbox" name="logiciels[]" value="<?= $l['id'] ?>" <?= isset($mesLogiciels[$l['id']]) ? 'checked' : '' ?>>
						<span><?= htmlspecialchars($l['nom']) ?></span>
					</label>
				<?php } ?>
			</div>
		</fieldset>

		<button class="btn btn-rose" type="submit">Enregistrer</button>
	</form>
</section>

<?php
render('default', true, [
	'title' => 'Modifier un membre',
	'css' => ['espace'],
	'content' => ob_get_clean(),
]);
?>
