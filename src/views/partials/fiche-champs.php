<?php if ($identiteModifiable) { ?>
	<label class="field">Prénom
		<input type="text" name="prenom" maxlength="50" value="<?= e($valeurs['prenom'] ?? '') ?>" required>
		<?= erreur($errors, 'prenom') ?>
	</label>

	<label class="field">Nom
		<input type="text" name="nom" maxlength="50" value="<?= e($valeurs['nom'] ?? '') ?>" required>
		<?= erreur($errors, 'nom') ?>
	</label>

	<label class="field field--full">Email (login)
		<input type="email" name="email" maxlength="150" value="<?= e($valeurs['email'] ?? '') ?>" required>
		<?= erreur($errors, 'email') ?>
	</label>
<?php } else { ?>
	<label class="field">Prénom
		<input type="text" value="<?= e($etudiant['prenom']) ?>" disabled>
	</label>

	<label class="field">Nom
		<input type="text" value="<?= e($etudiant['nom']) ?>" disabled>
	</label>

	<label class="field field--full">Email (login)
		<input type="email" value="<?= e($etudiant['email']) ?>" disabled>
		<span class="hint">Nom, prénom et email ne peuvent être changés que par un admin.</span>
	</label>
<?php } ?>

<label class="field">Niveau
	<select name="niveau" required>
		<?php foreach (['B1', 'B2'] as $n) { ?>
			<option value="<?= $n ?>" <?= ($valeurs['niveau'] ?? '') === $n ? 'selected' : '' ?>><?= $n ?></option>
		<?php } ?>
	</select>
	<?= erreur($errors, 'niveau') ?>
</label>

<label class="field">Contrat recherché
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

<label class="field field--full">Phrase d'accroche
	<textarea name="accroche" maxlength="255" rows="3"><?= e($valeurs['accroche'] ?? '') ?></textarea>
	<?= erreur($errors, 'accroche') ?>
</label>

<label class="field">Lien portfolio
	<input type="url" name="portfolio_url" maxlength="255" placeholder="https://" value="<?= e($valeurs['portfolio_url'] ?? '') ?>">
	<?= erreur($errors, 'portfolio_url') ?>
</label>

<label class="field">Téléphone
	<input type="tel" name="telephone" maxlength="20" value="<?= e($valeurs['telephone'] ?? '') ?>">
	<?= erreur($errors, 'telephone') ?>
</label>

<fieldset class="field field--full">
	<legend>Compétences</legend>
	<div class="chips">
		<?php foreach ($competences as $c) { ?>
			<label class="chip">
				<input type="checkbox" name="competences[]" value="<?= $c['id'] ?>" <?= in_array((int) $c['id'], $mesCompetences, true) ? 'checked' : '' ?>>
				<span><?= e($c['nom']) ?></span>
			</label>
		<?php } ?>
	</div>
	<?= erreur($errors, 'competences') ?>
</fieldset>

<fieldset class="field field--full">
	<legend>Logiciels</legend>
	<div class="chips">
		<?php foreach ($logiciels as $l) { ?>
			<label class="chip">
				<input type="checkbox" name="logiciels[]" value="<?= $l['id'] ?>" <?= in_array((int) $l['id'], $mesLogiciels, true) ? 'checked' : '' ?>>
				<span><?= e($l['nom']) ?></span>
			</label>
		<?php } ?>
	</div>
	<?= erreur($errors, 'logiciels') ?>
</fieldset>
