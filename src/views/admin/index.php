<?php ob_start() ?>

<section class="page">
	<a class="retour manrope" href="/deconnexion">Se déconnecter</a>
	<h1 class="bricolage-grotesque">Administration</h1>

	<div class="tuiles manrope">
		<a class="tuile" href="/admin/user"><strong><?= $nbUsers ?></strong> Utilisateurs</a>
		<a class="tuile tuile-turquoise" href="/admin/catalogue">Compétences & logiciels</a>
		<a class="tuile tuile-rose" href="/admin/projets">Projets des étudiants</a>
	</div>
</section>

<?php
render('default', true, [
	'title' => 'Admin',
	'css' => ['espace'],
	'content' => ob_get_clean(),
]);
?>
