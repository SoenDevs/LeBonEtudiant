<?php ob_start() ?>

<section class="hero">
	<p class="white bricolage-grotesque">Nos étudiants, à portée de main</p>
	<div class="hero__actions">
		<button class="manrope hero__cv">CVthèque</button>
		<button class="manrope hero__wizard">Wizard</button>
	</div>
</section>
<section class="students">
	<h1 class="blue bricolage-grotesque">L'actualité</h1>
	<?php foreach ($projects as $project) { ?>
		<?php $m = $project['membres'][0] ?? []; ?>
		<div class="student <?= ($m['specialite_id'] ?? null) == 1 ? 'student--dev' : (($m['specialite_id'] ?? null) == 2 ? 'student--cra' : 'student--mark') ?>">
			<div class="student__img">
				<img src="/assets/<?= $project['image'] ?>" onerror="this.src='/assets/img/projet-defaut.svg'" alt="">
			</div>
			<div class="student__infos">
				<div>
					<h2 class="manrope"><?= htmlspecialchars($project['titre']) ?></h2>

					<?php if ($project['membres']) { ?>
						<button class="groupe" type="button" popovertarget="groupe-<?= $project['id'] ?>">
							<?php foreach ($project['membres'] as $i => $m) { ?>
								<?php if ($i < 3) { ?>
									<img src="/assets/<?= $m['photo'] ?>" onerror="this.src='/assets/img/profil-defaut.svg'" alt="">
								<?php } ?>
							<?php } ?>
							<?php if (count($project['membres']) > 3) { ?>
								<ion-icon name="person-add"></ion-icon>
							<?php } ?>
						</button>

						<div class="popup manrope" id="groupe-<?= $project['id'] ?>" popover>
							<p>Projet de groupe</p>
							<?php foreach ($project['membres'] as $m) { ?>
								<a href="/profil?id=<?= $m['id'] ?>">
									<img src="/assets/<?= $m['photo'] ?>" onerror="this.src='/assets/img/profil-defaut.svg'" alt="">
									<?= htmlspecialchars($m['prenom'] . ' ' . $m['nom']) ?>
								</a>
							<?php } ?>
						</div>
					<?php } ?>
				</div>
				<p class="manrope"><?= $project['date_projet'] ?></p>
				<p class="manrope"><?= htmlspecialchars($project['accroche'] ?? '') ?></p>
				<a class="manrope" href="<?= htmlspecialchars($project['lien_portfolio'] ?? '') ?>">Lien Portfolio</a>
			</div>
		</div>
	<?php } ?>
</section>

<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => ['index'],
	'content' => ob_get_clean(),
]);
?>
