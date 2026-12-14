<?php ob_start() ?>

<section class="slides <?= $historique ? 'voir-historique' : '' ?>">
	<svg class="absolute party1" xmlns="http://www.w3.org/2000/svg" width="400" height="122" viewBox="0 0 315 122" fill="none">
		<path d="M-0.0234142 107.311C-0.0234142 107.311 68.8516 150.63 105.949 68.3347C106.327 67.4887 106.686 66.641 107.034 65.7816C109.776 59.0525 137.184 -0.605667 204.663 37.5627C209.065 40.0517 213.619 42.2681 218.34 44.0819C236.338 50.9593 286.559 67.5402 311.263 3.00082" stroke-width="6" stroke-miterlimit="10" stroke-linecap="round" stroke="#DF2C88" />
	</svg>
	<svg class="absolute party2" xmlns="http://www.w3.org/2000/svg" width="230" height="204" viewBox="0 0 230 204" fill="none">
		<path d="M3.0008 5.73785C3.0008 5.73785 85.2239 -18.2138 92.3973 75.5696C92.4668 76.5325 92.5191 77.4921 92.555 78.4599C92.8588 86.0448 98.5595 154.178 177.614 135.028C182.771 133.78 187.98 132.85 193.21 132.376C213.135 130.604 267.817 128.295 269.172 200.582" stroke-width="6" stroke-miterlimit="10" stroke-linecap="round" stroke="#50B9A8" />
	</svg>
	<svg class="absolute party3" xmlns="http://www.w3.org/2000/svg" width="295" height="151" viewBox="0 0 295 151" fill="none">
		<path d="M3.0007 147.506C3.0007 147.506 23.6686 64.3965 108.327 105.381C109.194 105.805 110.05 106.243 110.904 106.698C117.612 110.252 179.363 139.604 202.586 61.6487C204.102 56.5637 205.919 51.5946 208.141 46.8358C216.634 28.7249 242.15 -19.6935 305.303 15.5034" stroke-width="6" stroke-miterlimit="10" stroke-linecap="round" stroke="#DF2C88" />
	</svg>
	<div class="bloc-slides">
		<div class="haut">
			<h1 class="bricolage-grotesque">Slides</h1>
			<a href="/slides?historique"><ion-icon name="list"></ion-icon></a>
		</div>

		<p class="question bricolage-grotesque">Qui fera la différence ?</p>

		<div class="pile">
			<div class="fond-gauche"></div>
			<div class="fond-droite"></div>

			<?php if ($carte) { ?>
				<article class="carte manrope">
					<img src="/assets/<?= $carte['photo'] ?>" onerror="this.src='/assets/img/profil-defaut.svg'" alt="">

					<div class="details">
						<div class="entete">
							<h2 class="bricolage-grotesque"><?= htmlspecialchars($carte['prenom'] . ' ' . $carte['nom']) ?></h2>
							<span class="niveau"><?= $carte['niveau'] ?></span>
						</div>

						<div class="ligne">
							<span class="specialite"><?= htmlspecialchars($carte['specialite_nom']) ?></span>
							<span class="statut <?= $carte['statut'] ?>">
								<ion-icon name="<?= STATUTS[$carte['statut']]['icone'] ?>"></ion-icon>
								<?= STATUTS[$carte['statut']]['label'] ?>
							</span>
						</div>

						<p class="info"><ion-icon name="checkbox"></ion-icon> <?= ucfirst($carte['contrat']) ?></p>

						<?php if ($carte['email_public']) { ?>
							<p class="info"><ion-icon name="mail-outline"></ion-icon> <?= htmlspecialchars($carte['email']) ?></p>
						<?php } else { ?>
							<p class="info"><ion-icon name="mail-outline"></ion-icon> contact-compiegne@lamanu.fr</p>
						<?php } ?>

						<?php if ($carte['accroche']) { ?>
							<div class="bio">
								<p><ion-icon name="person"></ion-icon> Bio</p>
								<p><?= htmlspecialchars($carte['accroche']) ?></p>
							</div>
						<?php } ?>

						<?php if ($carte['portfolio_url']) { ?>
							<a class="info" href="<?= htmlspecialchars($carte['portfolio_url']) ?>" target="_blank"><ion-icon name="link"></ion-icon> Lien portfolio</a>
						<?php } ?>
					</div>
				</article>
			<?php } else { ?>
				<form class="fin manrope" method="post">
					<ion-icon name="sparkles"></ion-icon>
					<p>Vous avez vu tous les profils !</p>
					<button name="recommencer">Recommencer</button>
				</form>
			<?php } ?>
		</div>

		<?php if ($carte) { ?>
			<form class="choix" method="post">
				<input type="hidden" name="id" value="<?= $carte['id'] ?>">
				<button class="non" name="non"><ion-icon name="close"></ion-icon></button>
				<button class="oui" name="oui"><ion-icon name="heart"></ion-icon></button>
			</form>

			<script src="/assets/js/slides.js"></script>
		<?php } ?>
	</div>

	<div class="bloc-historique">
		<div class="haut">
			<h1 class="bricolage-grotesque">Mon historique</h1>
			<a href="/slides"><ion-icon name="arrow-forward"></ion-icon></a>
		</div>

		<ul class="historique manrope">
			<?php foreach ($gardes as $i => $et) { ?>
				<?php if ($i < 6 || $tout) { ?>
					<li>
						<a class="lien" href="/profil?id=<?= $et['id'] ?>">
							<img src="/assets/<?= $et['photo'] ?>" onerror="this.src='/assets/img/profil-defaut.svg'" alt="">
							<div>
								<p class="nom bricolage-grotesque"><?= htmlspecialchars($et['prenom'] . ' ' . $et['nom']) ?></p>
								<div class="ligne">
									<span class="specialite"><?= htmlspecialchars($et['specialite_nom']) ?></span>
									<span class="statut <?= $et['statut'] ?>">
										<ion-icon name="<?= STATUTS[$et['statut']]['icone'] ?>"></ion-icon>
										<?= STATUTS[$et['statut']]['label'] ?>
									</span>
								</div>
							</div>
						</a>

						<div class="droite">
							<span class="niveau"><?= $et['niveau'] ?></span>
							<?php if ($et['email_public']) { ?>
								<a class="mail" href="mailto:<?= htmlspecialchars($et['email']) ?>">Envoyer un mail</a>
							<?php } else { ?>
								<a class="mail" href="mailto:contact-compiegne@lamanu.fr">Envoyer un mail</a>
							<?php } ?>
						</div>
					</li>
				<?php } ?>
			<?php } ?>
		</ul>

		<?php if (count($gardes) > 6 && !$tout) { ?>
			<a class="voir-plus manrope" href="/slides?historique&tout">Voir plus</a>
		<?php } ?>

		<?php if (!$gardes) { ?>
			<p class="vide manrope">Aucun profil gardé pour l'instant. Glissez une carte vers la droite pour la garder ici.</p>
		<?php } ?>
	</div>
</section>

<?php
render('default', true, [
	'title' => 'Slides',
	'css' => ['slides'],
	'content' => ob_get_clean(),
]);
?>