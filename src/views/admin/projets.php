<?php ob_start() ?>

<section class="page">
	<a class="retour manrope" href="/admin">← Administration</a>
	<h1 class="bricolage-grotesque">Projets des étudiants</h1>

	<details class="cadre" <?= $form ? 'open' : '' ?>>
		<summary><?= empty($form['id']) ? 'Ajouter un projet' : 'Modifier le projet' ?></summary>

		<form class="form" method="post" action="/admin/projets" enctype="multipart/form-data">
			<input type="hidden" name="id" value="<?= $form['id'] ?? '' ?>">
			<span class="erreur"><?= $errors['global'] ?? '' ?></span>

			<label>Titre
				<input type="text" name="titre" value="<?= htmlspecialchars($form['titre'] ?? '') ?>" required>
				<span class="erreur"><?= $errors['titre'] ?? '' ?></span>
			</label>

			<label>Groupe
				<input type="text" name="groupe" value="<?= htmlspecialchars($form['groupe'] ?? '') ?>">
				<span class="erreur"><?= $errors['groupe'] ?? '' ?></span>
			</label>

			<label>Date
				<input type="date" name="date_projet" value="<?= $form['date_projet'] ?? '' ?>">
				<span class="erreur"><?= $errors['date_projet'] ?? '' ?></span>
			</label>

			<label>Lien
				<input type="url" name="lien_portfolio" value="<?= htmlspecialchars($form['lien_portfolio'] ?? '') ?>">
				<span class="erreur"><?= $errors['lien_portfolio'] ?? '' ?></span>
			</label>

			<label>Accroche
				<textarea name="accroche" rows="3"><?= htmlspecialchars($form['accroche'] ?? '') ?></textarea>
				<span class="erreur"><?= $errors['accroche'] ?? '' ?></span>
			</label>

			<label>Image
				<input type="file" name="image" accept="image/*">
				<span class="erreur"><?= htmlspecialchars($errors['image'] ?? '') ?></span>
			</label>

			<fieldset>
				<legend>Membres</legend>
				<div class="chips">
					<?php foreach ($etudiants as $et) { ?>
						<label class="chip">
							<input type="checkbox" name="membres[<?= $et['id'] ?>]" value="1" <?= isset($form['membres'][$et['id']]) ? 'checked' : '' ?>>
							<span><?= htmlspecialchars($et['prenom'] . ' ' . $et['nom']) ?></span>
						</label>
					<?php } ?>
				</div>
			</fieldset>

			<button class="btn btn-rose" name="enregistrer">Enregistrer</button>
		</form>
	</details>

	<form class="recherche manrope" method="get">
		<input type="search" name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Rechercher un projet">
		<button class="btn" type="submit">Rechercher</button>
	</form>

	<ul class="projets manrope">
		<?php foreach ($projets as $p) { ?>
			<li class="projet">
				<img src="/assets/<?= $p['image'] ?>" onerror="this.src='/assets/img/projet-defaut.svg'" alt="">

				<div class="infos">
					<h2 class="bricolage-grotesque"><?= htmlspecialchars($p['titre']) ?></h2>
					<p><?= $p['date_projet'] ?> <?= htmlspecialchars($p['groupe'] ?? '') ?></p>
					<p><?= htmlspecialchars($p['accroche'] ?? '') ?></p>
					<p>
						<?php foreach ($p['membres'] as $m) { ?>
							<span class="tag"><?= htmlspecialchars($m['prenom'] . ' ' . $m['nom']) ?></span>
						<?php } ?>
					</p>

					<form class="actions" method="post" action="/admin/projets">
						<input type="hidden" name="id" value="<?= $p['id'] ?>">
						<a class="btn" href="/admin/projets?modifier=<?= $p['id'] ?>">Modifier</a>
						<button class="btn btn-danger" name="supprimer" onclick="return confirm('Supprimer ce projet ?')">Supprimer</button>
					</form>
				</div>
			</li>
		<?php } ?>
	</ul>

	<?php if (!$projets) { ?>
		<p class="vide manrope">Aucun projet.</p>
	<?php } ?>
</section>

<?php
render('default', true, [
	'title' => 'Projets des étudiants',
	'css' => ['espace'],
	'content' => ob_get_clean(),
]);
?>
