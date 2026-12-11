<?php ob_start() ?>

<section class="page">
	<div class="page__top manrope">
		<a class="link" href="/admin/user">← Utilisateurs</a>
	</div>

	<h1 class="page__title bricolage-grotesque">Modifier un membre</h1>

	<form class="card form manrope" method="post" action="/admin/membre?id=<?= $id ?>">
		<span class="error field--full"><?= $errors['global'] ?? '' ?></span>

		<?php $identiteModifiable = true; require 'views/partials/fiche-champs.php'; ?>

		<label class="field field--full">Statut
			<select name="statut">
				<?php foreach (STATUTS as $val => $label) { ?>
					<option value="<?= $val ?>" <?= $etudiant['statut'] === $val ? 'selected' : '' ?>><?= $label ?></option>
				<?php } ?>
			</select>
			<span class="error"><?= $errors['statut'] ?? '' ?></span>
		</label>

		<button class="btn btn--primary field--full" type="submit">Enregistrer</button>
	</form>
</section>

<?php
render('default', true, [
	'title' => 'Modifier un membre',
	'css' => 'admin/admin',
	'content' => ob_get_clean(),
]);
?>
