<?php ob_start() ?>

<section class="hero">
	<p class="white bricolage-grotesque">Nos étudiants, à portée de main</p>
	<div class="hero__actions">
		<div class="manrope hero__cv">CVthèque</div>
		<div class="manrope hero__wizard">Wizard</div>
	</div>
</section>
<section class="students">
	<h1 class="blue bricolage-grotesque">L'actualité</h1>
	<?php foreach ($projects as $project) { ?>
		<div class="student">
			<div class="student__img">
				<img src="../assets/<?= $project['image'] ?>" alt="">
			</div>
			<div class="student__infos">
				<div>
					<h2 class="manrope"><?= $project['titre'] ?></h2>
					<div class="student__pfp">
						<!-- faudra remplacer par les photos dans la db -->
						<img src="../assets/img/handshake.jpg" alt="">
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