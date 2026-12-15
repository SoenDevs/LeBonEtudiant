<?php ob_start() ?>

<section class="hero">
	<svg class="hero__vagues" viewBox="0 0 1512 897" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
		<path d="M0 346C35 368 70 381 107 381C195 381 245 305 268 220C290 138 345 83 420 83C452 83 484 91 512 106C552 128 595 142 635 142C710 142 770 90 798 0" stroke="#50B9A8" />
		<path d="M573 0C535 40 515 82 515 128C515 200 570 258 640 298C705 335 748 385 748 454C748 500 730 543 700 576C660 620 628 675 628 732C628 790 640 840 660 897" stroke="#E02A88" />
	</svg>
	<div class="decos-pc">
		<span class="rond rond-pc turquoise ix-pc-rond1"></span>
		<span class="rond rond-pc rose ix-pc-rond2"></span>
		<span class="rond rond-pc bleu ix-pc-rond3"></span>
	</div>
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
	<div class="wizard-overlay"></div>
	<div class="wizard-popup" id="wizardPopup">
		<svg class="popup__vague" viewBox="0 0 134 100" fill="none">
			<path d="M-4 93C4 96 10 97 16 97C34 97 41 82 43 62C45 42 52 29 67 29C80 29 92 36 106 36C124 36 131 22 131 -4" stroke="currentColor" stroke-width="4" />
		</svg>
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
	<div class="decos-pc">
		<svg class="vague-pc ix-pc-haut" viewBox="0 0 1512 375" preserveAspectRatio="none" fill="none">
			<path class="rose" d="M0 373C60 350 95 280 112 225C135 135 195 85 262 85C300 85 330 95 360 111C410 135 455 142 490 142C560 142 615 90 641 0" />
		</svg>
		<svg class="vague-pc ix-pc-bas" viewBox="0 0 1512 200" preserveAspectRatio="none" fill="none">
			<path class="turquoise" d="M755 200C780 173 815 160 853 160C895 160 937 176 977 200" />
			<path class="turquoise" d="M1245 200C1264 176 1272 152 1289 128C1325 72 1375 42 1430 42C1460 42 1487 48 1512 60" />
		</svg>
	</div>
	<?php render('partials/vague', true, ['forme' => 1, 'classe' => 'turquoise ix-vague1']) ?>
	<?php render('partials/vague', true, ['forme' => 2, 'classe' => 'rose ix-vague2']) ?>
	<span class="deco rond rose ix-rond1"></span>
	<span class="deco rond rose ix-rond2"></span>
	<?php render('partials/vague', true, ['forme' => 2, 'classe' => 'rose ix-vague3']) ?>
	<?php render('partials/vague', true, ['forme' => 3, 'classe' => 'turquoise ix-vague4']) ?>
	<h1 class="blue bricolage-grotesque rond-titre">L'actualité</h1>
	<div class="students__liste">
	<span class="rond rond-pc rose ix-pc-rond4"></span>
	<span class="rond rond-pc turquoise ix-pc-rond5"></span>
	<?php foreach ($projects as $project) { ?>
		<?php $m = $project['membres'][0] ?? []; ?>
		<div class="student <?= ($m['specialite_id'] ?? null) == 1 ? 'student--cra' : (($m['specialite_id'] ?? null) == 3 ? 'student--dev' : 'student--mark') ?>">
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
				<?php if ($project['lien_portfolio']) { ?>
					<a class="manrope student__lien" href="<?= htmlspecialchars($project['lien_portfolio']) ?>" target="_blank">Lien Portfolio <ion-icon name="open-outline"></ion-icon></a>
				<?php } ?>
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