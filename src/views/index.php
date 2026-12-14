<?php ob_start() ?>

<section class="hero">
	<p class="white bricolage-grotesque">Nos étudiants, à portée de main</p>
	<div class="hero__actions">
		<a class="manrope hero__cv" href="/cvteck">CVthèque</a>
		<button class="manrope hero__wizard">Wizard</button>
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
					<input type="checkbox" id="checkB1">
					<label class="blue manrope" for="checkB1">Un(e) premier(ère) année</label>
				</div>
				<div>
					<input type="checkbox" id="checkB2">
					<label class="blue manrope" for="checkB2">Un(e) deuxième année</label>
				</div>
			</div>
		</div>
		<div class="wizard-step">
			<p class="blue bricolage-grotesque popup__title">Quelle spécialité ?</p>
			<div class="popup__check">
				<div>
					<input type="checkbox" id="checkS1">
					<label class="blue manrope" for="checkS1">Développement</label>
				</div>
				<div>
					<input type="checkbox" id="checkS2">
					<label class="blue manrope" for="checkS2">Création</label>
				</div>
				<div>
					<input type="checkbox" id="checkS3">
					<label class="blue manrope" for="checkS3">Marketing</label>
				</div>
			</div>
		</div>
		<div class="wizard-step">
			<p class="blue bricolage-grotesque popup__title">Quel type de contrat ?</p>
			<div class="popup__check">
				<div>
					<input type="checkbox" id="checkN1">
					<label class="blue manrope" for="checkN1">Stage</label>
				</div>
				<div>
					<input type="checkbox" id="checkN2">
					<label class="blue manrope" for="checkN2">Alternance</label>
				</div>
			</div>
		</div>

		<button class="manrope popup__btn" id="wizardNext">Suivant</button>

		<div class="popup__bar">
			<div class="popup__progress"></div>
		</div>
	</div>
</section>
<section class="students">
	<svg class="absolute party1" xmlns="http://www.w3.org/2000/svg" width="326" height="97" viewBox="0 0 326 97" fill="none">
		<path d="M2.47153 77.5487C2.47153 77.5487 66.9634 127.159 111.642 48.7199C112.097 47.9132 112.536 47.1031 112.962 46.2803C116.326 39.8392 149.227 -16.9745 212.814 27.3757C216.962 30.268 221.287 32.9031 225.817 35.1533C243.087 43.6941 291.525 64.9284 322.194 3.00068" stroke-width="6" stroke-miterlimit="10" stroke-linecap="round" stroke="#50B9A8" />
	</svg>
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