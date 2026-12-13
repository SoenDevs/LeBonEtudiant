<?php ob_start() ?>

<section class="page">
	<div class="page__top manrope">
		<span class="eyebrow">Espace admin</span>
		<a class="link" href="/deconnexion">Se déconnecter</a>
	</div>

	<h1 class="page__title bricolage-grotesque">Administration</h1>

	<div class="tiles manrope">
		<a class="tile" href="/admin/user">
			<span class="tile__number"><?= $nbUsers ?></span>
			<span class="tile__label">Utilisateurs</span>
			<span class="tile__meta">Créer, modifier, réinitialiser, supprimer</span>
		</a>
	</div>
</section>

<?php
render('default', true, [
	'title' => 'Admin',
	'css' => 'admin/admin',
	'content' => ob_get_clean(),
]);
?>
