<?php ob_start() ?>

<section class="admin">
	<a class="admin__back manrope" href="/deconnexion">Se déconnecter</a>
	<h1 class="bricolage-grotesque">Administration</h1>

	<div class="admin__cards">
		<a class="admin__card manrope" href="/admin/user">
			<span class="admin__card-number"><?= $nbUsers ?></span>
			<span>Utilisateurs</span>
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
