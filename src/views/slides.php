<?php ob_start() ?>

<div class="decos-pc">
	<svg class="vague-pc sl-pc-haut" viewBox="0 0 1091 278" preserveAspectRatio="none" fill="none">
		<path class="rose" d="M0 226C169 277 138 75 228 30C329 -21 420 147 528 0" />
		<path class="turquoise" d="M510 0C603 168 726 -2 826 52C846 63 865 84 875 105C889 135 893 167 906 197C941 278 1018 288 1091 260" />
	</svg>
	<svg class="vague-pc sl-pc-bas" viewBox="0 0 1091 100" preserveAspectRatio="none" fill="none">
		<path class="turquoise" d="M0 6C209 204 324 -121 556 100" />
	</svg>
	<span class="rond rond-pc rose sl-pc-rond1"></span>
	<span class="rond rond-pc turquoise sl-pc-rond2"></span>
	<span class="rond rond-pc rose sl-pc-rond3"></span>
	<span class="rond rond-pc turquoise sl-pc-rond4"></span>
	<span class="rond rond-pc bleu sl-pc-rond5"></span>
	<span class="rond rond-pc rose sl-pc-rond6"></span>
</div>

<section class="slides <?= $historique ? 'voir-historique' : '' ?>">
	<div class="bloc-slides">
		<?php render('partials/vague', true, ['forme' => 1, 'classe' => 'rose sl-vague1']) ?>
		<?php render('partials/vague', true, ['forme' => 2, 'classe' => 'turquoise sl-vague2']) ?>
		<?php render('partials/vague', true, ['forme' => 3, 'classe' => 'rose sl-vague3']) ?>
		<span class="deco rond turquoise sl-rond"></span>
		<div class="haut">
			<h1 class="bricolage-grotesque rond-titre">Slides</h1>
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

	<div class="bloc-historique" id="historique">
		<?php render('partials/vague', true, ['forme' => 2, 'classe' => 'turquoise hi-vague1']) ?>
		<span class="deco rond rose hi-rond1"></span>
		<span class="deco rond rose hi-rond2"></span>
		<?php render('partials/vague', true, ['forme' => 3, 'classe' => 'rose sl-vague3']) ?>
		<span class="deco rond turquoise sl-rond"></span>
		<div class="haut">
			<h1 class="bricolage-grotesque rond-titre">Mon historique</h1>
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
							<form class="retirer" method="post">
								<span class="niveau"><?= $et['niveau'] ?></span>
								<input type="hidden" name="id" value="<?= $et['id'] ?>">
								<button name="retirer" title="Retirer de l'historique" aria-label="Retirer <?= htmlspecialchars($et['prenom']) ?> de l'historique"><ion-icon name="trash-outline"></ion-icon></button>
							</form>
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