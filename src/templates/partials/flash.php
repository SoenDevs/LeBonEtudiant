<?php if (isset($_SESSION['flash'])) { ?>
	<div class="flash flash--<?= $_SESSION['flash']['type'] ?> manrope">
		<p><?= htmlspecialchars($_SESSION['flash']['texte']) ?></p>
		<?php if (isset($_SESSION['flash']['mdp'])) { ?>
			<p>Login : <strong><?= htmlspecialchars($_SESSION['flash']['email']) ?></strong></p>
			<p>Mot de passe temporaire : <strong><?= $_SESSION['flash']['mdp'] ?></strong></p>
		<?php } ?>
		<button class="flash__close" type="button" onclick="this.parentElement.remove()">×</button>
	</div>
	<?php unset($_SESSION['flash']) ?>
<?php } ?>
