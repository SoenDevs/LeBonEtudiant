<?php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
if (!$flash) return;
?>
<div class="flash flash--<?= $flash['type'] ?> manrope" role="status">
	<p><?= e($flash['texte']) ?></p>
	<?php if (!empty($flash['mdp'])) { ?>
		<p>Login : <strong><?= e($flash['email']) ?></strong></p>
		<p>Mot de passe temporaire : <code class="flash__mdp"><?= e($flash['mdp']) ?></code></p>
		<p class="hint">Notez-le maintenant : il ne sera plus affiché.</p>
	<?php } ?>
	<button class="flash__close" type="button" aria-label="Fermer" onclick="this.parentElement.remove()">×</button>
</div>
