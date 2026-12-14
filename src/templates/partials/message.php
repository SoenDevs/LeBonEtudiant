<?php if (isset($_SESSION['success'])) { ?>
	<p class="message manrope"><?= htmlspecialchars($_SESSION['success']) ?></p>
	<?php unset($_SESSION['success']) ?>
<?php } ?>

<?php if (isset($_SESSION['error'])) { ?>
	<p class="message message-error manrope"><?= htmlspecialchars($_SESSION['error']) ?></p>
	<?php unset($_SESSION['error']) ?>
<?php } ?>
