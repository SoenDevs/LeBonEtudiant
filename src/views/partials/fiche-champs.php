<?php $verrou = $identiteModifiable ? '' : 'disabled' ?>

<label class="field">Prénom
	<input type="text" name="prenom" value="<?= htmlspecialchars($etudiant['prenom']) ?>" <?= $verrou ?> required>
	<span class="error"><?= $errors['prenom'] ?? '' ?></span>
</label>

<label class="field">Nom
	<input type="text" name="nom" value="<?= htmlspecialchars($etudiant['nom']) ?>" <?= $verrou ?> required>
	<span class="error"><?= $errors['nom'] ?? '' ?></span>
</label>

<label class="field field--full">Email (login)
	<input type="email" name="email" value="<?= htmlspecialchars($etudiant['email'] ?? '') ?>" <?= $verrou ?> required>
	<span class="error"><?= $errors['email'] ?? '' ?></span>
</label>

<label class="field">Niveau
	<select name="niveau">
		<?php foreach (['B1', 'B2'] as $n) { ?>
			<option <?= $etudiant['niveau'] === $n ? 'selected' : '' ?>><?= $n ?></option>
		<?php } ?>
	</select>
	<span class="error"><?= $errors['niveau'] ?? '' ?></span>
</label>

<label class="field">Contrat
	<select name="contrat">
		<?php foreach (['stage', 'alternance'] as $c) { ?>
			<option <?= $etudiant['contrat'] === $c ? 'selected' : '' ?>><?= $c ?></option>
		<?php } ?>
	</select>
	<span class="error"><?= $errors['contrat'] ?? '' ?></span>
</label>

<label class="field field--full">Spécialité
	<select name="specialite_id">
		<?php foreach ($specialites as $s) { ?>
			<option value="<?= $s['id'] ?>" <?= $etudiant['specialite_id'] == $s['id'] ? 'selected' : '' ?>><?= $s['nom'] ?></option>
		<?php } ?>
	</select>
	<span class="error"><?= $errors['specialite_id'] ?? '' ?></span>
</label>

<label class="field field--full">Accroche
	<textarea name="accroche" rows="3"><?= htmlspecialchars($etudiant['accroche'] ?? '') ?></textarea>
	<span class="error"><?= $errors['accroche'] ?? '' ?></span>
</label>

<label class="field">Portfolio
	<input type="url" name="portfolio_url" value="<?= htmlspecialchars($etudiant['portfolio_url'] ?? '') ?>">
	<span class="error"><?= $errors['portfolio_url'] ?? '' ?></span>
</label>

<label class="field">Téléphone
	<input type="tel" name="telephone" value="<?= htmlspecialchars($etudiant['telephone'] ?? '') ?>">
	<span class="error"><?= $errors['telephone'] ?? '' ?></span>
</label>

<fieldset class="field field--full">
	<legend>Compétences</legend>
	<div class="chips">
		<?php foreach ($competences as $c) { ?>
			<label class="chip">
				<input type="checkbox" name="competences[]" value="<?= $c['id'] ?>" <?= in_array($c['id'], $mesCompetences) ? 'checked' : '' ?>>
				<span><?= $c['nom'] ?></span>
			</label>
		<?php } ?>
	</div>
	<span class="error"><?= $errors['competences'] ?? '' ?></span>
</fieldset>

<fieldset class="field field--full">
	<legend>Logiciels</legend>
	<div class="chips">
		<?php foreach ($logiciels as $l) { ?>
			<label class="chip">
				<input type="checkbox" name="logiciels[]" value="<?= $l['id'] ?>" <?= in_array($l['id'], $mesLogiciels) ? 'checked' : '' ?>>
				<span><?= $l['nom'] ?></span>
			</label>
		<?php } ?>
	</div>
	<span class="error"><?= $errors['logiciels'] ?? '' ?></span>
</fieldset>
