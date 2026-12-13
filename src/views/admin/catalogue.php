<?php ob_start() ?>

<section class="page">
	<a class="retour manrope" href="/admin">← Administration</a>
	<h1 class="bricolage-grotesque">Compétences & logiciels</h1>

	<div class="catalogue manrope">
		<div class="cadre">
			<h2 class="bricolage-grotesque">Compétences</h2>

			<form class="item" method="post" action="/admin/catalogue">
				<input type="hidden" name="type" value="competence">
				<input type="text" name="nom" placeholder="Nouvelle compétence" required>
				<button class="btn btn-rose" name="ajouter">Ajouter</button>
			</form>

			<?php foreach ($competences as $c) { ?>
				<form class="item" method="post" action="/admin/catalogue">
					<input type="hidden" name="type" value="competence">
					<input type="hidden" name="id" value="<?= $c['id'] ?>">
					<input type="text" name="nom" value="<?= htmlspecialchars($c['nom']) ?>" required>
					<button class="btn" name="renommer">OK</button>
					<button class="btn btn-danger" name="supprimer" formnovalidate onclick="return confirm('Supprimer ?')">X</button>
				</form>
			<?php } ?>
		</div>

		<div class="cadre">
			<h2 class="bricolage-grotesque">Logiciels</h2>

			<form class="item" method="post" action="/admin/catalogue">
				<input type="hidden" name="type" value="logiciel">
				<input type="text" name="nom" placeholder="Nouveau logiciel" required>
				<button class="btn btn-rose" name="ajouter">Ajouter</button>
			</form>

			<?php foreach ($logiciels as $l) { ?>
				<form class="item" method="post" action="/admin/catalogue">
					<input type="hidden" name="type" value="logiciel">
					<input type="hidden" name="id" value="<?= $l['id'] ?>">
					<input type="text" name="nom" value="<?= htmlspecialchars($l['nom']) ?>" required>
					<button class="btn" name="renommer">OK</button>
					<button class="btn btn-danger" name="supprimer" formnovalidate onclick="return confirm('Supprimer ?')">X</button>
				</form>
			<?php } ?>
		</div>
	</div>
</section>

<?php
render('default', true, [
	'title' => 'Compétences & logiciels',
	'css' => ['espace'],
	'content' => ob_get_clean(),
]);
?>
