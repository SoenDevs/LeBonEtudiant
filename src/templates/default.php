<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="/assets/css/style.css">
	<?php foreach ($css as $fichier) { ?>
		<link rel="stylesheet" href="/assets/css/<?= $fichier ?>.css">
	<?php } ?>
	<title>Document<?= isset($title) ? ' - ' . $title : '' ?></title>
</head>

<body>
	<main>
		<?php render("partials/header", true) ?>
		<?php render("partials/message", true) ?>
		<div class="page-contenu"><?= $content ?></div>
		<?php render("partials/footer", true) ?>
		<?php render("partials/nav", true) ?>
	</main>

	<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
</body>

</html>
