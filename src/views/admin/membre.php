<?php ob_start() ?>

<section class="page">
	<div class="page__top manrope">
		<a class="link" href="/admin/user">← Utilisateurs</a>
	</div>

	<h1 class="page__title bricolage-grotesque"><?= e("{$etudiant['prenom']} {$etudiant['nom']}") ?></h1>

	<form class="card form manrope" method="post" action="/admin/membre?id=<?= $etudiant['id'] ?>">
		<?= erreur($errors, 'global') ?>

		<?php $identiteModifiable = true; require 'views/partials/fiche-champs.php'; ?>

		<label class="field field--full">Statut
			<select name="statut" required>
				<?php foreach (STATUTS as $val => $label) { ?>
					<option value="<?= $val ?>" <?= ($valeurs['statut'] ?? '') === $val ? 'selected' : '' ?>><?= $label ?></option>
				<?php } ?>
			</select>
			<?= erreur($errors, 'statut') ?>
		</label>

		<div class="actions field--full">
			<a class="btn btn--ghost" href="/admin/user">Annuler</a>
			<button class="btn btn--primary" type="submit">Enregistrer</button>
		</div>
	</form>
</section>

<?php
render('default', true, [
	'title' => 'Modifier un membre',
	'css' => 'admin/admin',
	'content' => ob_get_clean(),
]);
?>
