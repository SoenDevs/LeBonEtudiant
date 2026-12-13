<?php ob_start() ?>

<section class="erreur-404">
	<p class="code bricolage-grotesque">404</p>
	<h1 class="bricolage-grotesque">Page introuvable</h1>
	<p class="manrope">Cette page n'existe pas ou a été déplacée.</p>
	<a class="manrope" href="/">Retour à l'accueil</a>
</section>

<?php
render('default', true, [
	'title' => 'Page introuvable',
	'css' => ['404'],
	'content' => ob_get_clean(),
]);
?>
