<?php ob_start() ?>

<section class="hero">
	<div class="hero__logo">
		<svg xmlns="http://www.w3.org/2000/svg" width="22" height="15" viewBox="0 0 22 15" fill="none">
			<path d="M4.99731 6.67565L4.82759 9.65517C4.80244 10.0889 5.06017 10.4912 5.60076 10.8621C6.14134 11.2329 6.87994 11.5268 7.81654 11.7437C8.75314 11.9605 9.76832 12.069 10.8621 12.069C11.9558 12.069 12.971 11.9605 13.9076 11.7437C14.8442 11.5268 15.5828 11.2329 16.1234 10.8621C16.664 10.4912 16.9217 10.0889 16.8966 9.65517L16.7268 6.67565L11.3147 8.38227C11.1764 8.42627 11.0255 8.44827 10.8621 8.44827C10.6986 8.44827 10.5478 8.42627 10.4095 8.38227L4.99731 6.67565ZM0 3.62069C0 3.76527 0.0691452 3.8627 0.207436 3.91298L10.7678 7.23195C10.7929 7.23824 10.8244 7.24138 10.8621 7.24138C10.8998 7.24138 10.9312 7.23824 10.9564 7.23195L17.104 5.2896C17.3743 5.50332 17.5974 5.85376 17.7734 6.34092C17.9494 6.82808 18.0563 7.3891 18.094 8.02398C17.698 8.25027 17.5 8.59285 17.5 9.05172C17.5 9.48545 17.6823 9.82175 18.0469 10.0606L17.5 14.1433C17.4874 14.2313 17.5126 14.3099 17.5754 14.379C17.632 14.4482 17.7074 14.4828 17.8017 14.4828H19.6121C19.7064 14.4828 19.7818 14.4482 19.8384 14.379C19.9012 14.3099 19.9264 14.2313 19.9138 14.1433L19.3669 10.0606C19.7315 9.82175 19.9138 9.48545 19.9138 9.05172C19.9138 8.59285 19.7095 8.24398 19.3009 8.00512C19.2318 6.70393 18.9238 5.66676 18.3769 4.89359L21.5167 3.91298C21.655 3.8627 21.7241 3.76527 21.7241 3.62069C21.7241 3.47611 21.655 3.37868 21.5167 3.32839L10.9564 0.00942888C10.9312 0.00314296 10.8998 0 10.8621 0C10.8244 0 10.7929 0.00314296 10.7678 0.00942888L0.207436 3.32839C0.0691452 3.37868 0 3.47611 0 3.62069Z" fill="white" />
		</svg>
		<p class="white manrope">LebonÉtudiant</p>
	</div>
	<p class="white bricolage-grotesque">Nos étudiants, à portée de main</p>
	<div class="hero__actions">
		<div class="manrope hero__cv">CVthèque</div>
		<div class="manrope hero__wizard">Wizard</div>
	</div>
</section>
<section class="students">
	<h1 class="bricolage-grotesque">L'actualité</h1>
	<?php foreach ($projects as $project) { ?>
		<div class="student">
			<div class="student__img">
				<img src="../assets/<?= $project['image'] ?>" alt="">
			</div>
			<div class="student__infos">
				<div>
					<h2 class="manrope"><?= $project['titre'] ?></h2>
					<div class="student__pfps">
						<?php foreach (explode(',', $project['photos'] ?? '') as $i => $photo) { ?>
							<?php if ($i < 3) { ?>
								<img class="student__pfp" src="../assets/<?= $photo ?>" alt="">
							<?php } elseif ($i === 3) { ?>
								<span class="student__pfp">+</span>
							<?php } ?>
						<?php } ?>
					</div>
				</div>
				<p class="manrope"><?= $project['date_projet'] ?></p>
				<p class="manrope"><?= $project['accroche'] ?></p>
				<a class="manrope" href="<?= $project['lien_portfolio'] ?>">Lien Portfolio</a>
			</div>
		</div>
	<?php } ?>
</section>

<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>