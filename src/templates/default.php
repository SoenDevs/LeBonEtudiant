<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="/assets/css/style.css">
	<?php if (!empty($css)) { ?>
		<link rel="stylesheet" href="/assets/css/<?= $css ?>.css">
	<?php } ?>
	<title>Document<?= isset($title) ? ' - ' . $title : '' ?></title>
</head>

<body>
	<main>
		<?php render("partials/header", true) ?>
		<?php render("partials/flash", true) ?>
		<?= $content ?>
		<?php render("partials/footer", true) ?>
	</main>

	<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
	<script src="/assets/js/Script.js"></script>
</body>

</html>
