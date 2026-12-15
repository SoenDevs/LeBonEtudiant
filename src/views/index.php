<?php ob_start() ?>

<section class="hero">
	<!-- Grandes vagues : seulement sur PC (coordonnées de la maquette PC) -->
	<svg class="hero__vagues" viewBox="0 0 1512 1100" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
		<path d="M0 346 C40 375, 80 390, 120 375 C170 350, 230 250, 280 170 C320 105, 370 80, 420 80 C480 80, 520 110, 580 125 C650 140, 720 110, 800 0" stroke="#50B9A8" />
		<path d="M575 0 C530 60, 500 160, 540 230 C580 300, 700 350, 735 430 C770 520, 720 600, 670 660 C620 720, 610 820, 660 870 C690 900, 720 890, 740 894" stroke="#E02A88" />
		<path d="M835 666 C810 750, 750 820, 660 821 C580 822, 520 770, 440 764 C360 760, 310 820, 285 920 C260 1010, 200 1080, 110 1081 C60 1082, 20 1065, 0 1046" stroke="#E02A88" />
	</svg>
	<div class="hero__texte">
		<p class="white bricolage-grotesque">Nos étudiants,<br>à portée de main.</p>
		<div class="hero__actions">
			<a class="manrope hero__cv" href="/cvteck">CVthèque</a>
			<button class="manrope hero__wizard">Wizard</button>
		</div>
	</div>
	<!-- Image ronde + pastilles : seulement sur PC -->
	<div class="hero__image"></div>
	<div class="hero__pastilles">
		<span></span>
		<span></span>
		<span></span>
	</div>
	<div class="wizard-popup" id="wizardPopup">
		<div class="popup__head">
			<ion-icon id="popup__close" class="blue" name="close"></ion-icon>
			<h2 class="blue bricolage-grotesque">Wizard</h2>
		</div>
		<div class="wizard-step active">
			<p class="blue bricolage-grotesque popup__title">Qui recherchez-vous ?</p>
			<div class="popup__check">
				<div>
					<input type="checkbox" id="checkB1" name="niveau" value="B1">
					<label class="blue manrope" for="checkB1">Un(e) premier(ère) année</label>
				</div>
				<div>
					<input type="checkbox" id="checkB2" name="niveau" value="B2">
					<label class="blue manrope" for="checkB2">Un(e) deuxième année</label>
				</div>
			</div>
		</div>
		<div class="wizard-step">
			<p class="blue bricolage-grotesque popup__title">Quelle spécialité ?</p>
			<div class="popup__check">
				<div>
					<input type="checkbox" id="checkS1" name="specialite" value="2">
					<label class="blue manrope" for="checkS1">Développement</label>
				</div>
				<div>
					<input type="checkbox" id="checkS2" name="specialite" value="1">
					<label class="blue manrope" for="checkS2">Création</label>
				</div>
				<div>
					<input type="checkbox" id="checkS3" name="specialite" value="3">
					<label class="blue manrope" for="checkS3">Marketing</label>
				</div>
			</div>
		</div>
		<div class="wizard-step">
			<p class="blue bricolage-grotesque popup__title">Quel type de contrat ?</p>
			<div class="popup__check">
				<div>
					<input type="checkbox" id="checkN1" name="contrat" value="stage">
					<label class="blue manrope" for="checkN1">Stage</label>
				</div>
				<div>
					<input type="checkbox" id="checkN2" name="contrat" value="alternance">
					<label class="blue manrope" for="checkN2">Alternance</label>
				</div>
			</div>
		</div>

		<div class="popup__boutons">
			<button class="manrope popup__btn popup__btn--precedent" id="wizardPrev">Précédent</button>
			<button class="manrope popup__btn" id="wizardNext">Suivant</button>
		</div>

		<div class="popup__bar">
			<div class="popup__progress"></div>
		</div>
	</div>
</section>
<section class="students">
	<?php render('partials/vague', true, ['forme' => 1, 'classe' => 'turquoise ix-vague1']) ?>
	<?php render('partials/vague', true, ['forme' => 2, 'classe' => 'rose ix-vague2']) ?>
	<span class="deco rond rose ix-rond1"></span>
	<span class="deco rond rose ix-rond2"></span>
	<?php render('partials/vague', true, ['forme' => 2, 'classe' => 'rose ix-vague3']) ?>
	<?php render('partials/vague', true, ['forme' => 3, 'classe' => 'turquoise ix-vague4']) ?>
	<h1 class="blue bricolage-grotesque">L'actualité</h1>
	<div class="students__liste">
		<?php foreach ($projects as $project) { ?>
			<?php $m = $project['membres'][0] ?? []; ?>
			<div class="student <?= ($m['specialite_id'] ?? null) == 1 ? 'student--cra' : (($m['specialite_id'] ?? null) == 2 ? 'student--dev' : 'student--mark') ?>">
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
	</div>
</section>

<script src="../assets/js/index.js"></script>
<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => ['index'],
	'content' => ob_get_clean(),
]);
?>