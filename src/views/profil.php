<?php ob_start() ?>

<div class="decos-pc">
	<svg class="vague-pc pr-pc-haut" viewBox="0 0 1512 224" preserveAspectRatio="none" fill="none">
		<path class="bleu" d="M0 170C27 188 47 199 80 204C160 210 205 165 240 114C272 74 283 30 333 0" />
		<path class="bleu" d="M490 0C505 8 525 22 540 34C580 66 625 83 670 83C735 83 780 50 814 0" />
		<path class="turquoise" d="M717 0C745 62 800 99 862 99C920 99 975 70 1015 40C1040 20 1060 7 1085 0" />
		<path class="turquoise" d="M1208 0C1310 41 1327 260 1512 214" />
	</svg>
	<span class="rond rond-pc turquoise pr-pc-rond1"></span>
	<span class="rond rond-pc rose pr-pc-rond4"></span>
</div>

<?php if ($moi) { ?>
	<form method="post" action="/etudiant" enctype="multipart/form-data">
<?php } ?>

<section class="profil manrope">
	<?php render('partials/vague', true, ['forme' => 3, 'classe' => 'rose pr-vague1']) ?>
	<span class="deco rond rose pr-rond1"></span>
	<span class="deco rond turquoise pr-rond2"></span>
	<?php render('partials/vague', true, ['forme' => 1, 'classe' => 'turquoise pr-vague2']) ?>
	<div class="photo">
		<svg class="vague-pc pr-pc-milieu" viewBox="0 0 1512 240" preserveAspectRatio="none" fill="none">
			<path class="rose" d="M660 35C695 15 730 3 767 3C850 3 905 67 940 133C975 202 1030 240 1090 240C1145 240 1190 212 1222 187C1275 149 1325 125 1375 125C1435 125 1480 162 1512 218" />
		</svg>
		<img src="/assets/<?= $fiche['photo'] ?>" onerror="this.src='/assets/img/profil-defaut.svg'" alt="">
		<?php if (!$moi) { ?>
			<a href="javascript:history.back()"><ion-icon name="arrow-back"></ion-icon></a>
		<?php } ?>
		<span class="rond rond-pc turquoise pr-pc-rond2"></span>
	</div>

	<div class="contenu">
		<div class="entete">
			<h1 class="bricolage-grotesque"><?= htmlspecialchars($fiche['prenom'] . ' ' . $fiche['nom']) ?></h1>
			<span class="niveau"><?= $fiche['niveau'] ?></span>
		</div>

		<?php if ($moi) { ?>
			<?php foreach ($errors as $erreur) { ?>
				<p class="erreur"><?= htmlspecialchars($erreur) ?></p>
			<?php } ?>

			<label class="boite">Photo <input type="file" name="photo" accept="image/*"></label>

			<div class="ligne">
				<select class="specialite" name="specialite_id">
					<?php foreach ($specialites as $s) { ?>
						<option value="<?= $s['id'] ?>" <?= $fiche['specialite_id'] == $s['id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['nom']) ?></option>
					<?php } ?>
				</select>
				<select class="statut <?= $fiche['statut'] ?>" name="statut" onchange="this.className = 'statut ' + this.value">
					<?php foreach (STATUTS as $valeur => $statut) { ?>
						<option value="<?= $valeur ?>" <?= $fiche['statut'] === $valeur ? 'selected' : '' ?>><?= $statut['label'] ?></option>
					<?php } ?>
				</select>
			</div>

			<p class="contrat">
				<ion-icon name="search"></ion-icon> Recherche :
				<label><input type="radio" name="contrat" value="stage" <?= $fiche['contrat'] === 'stage' ? 'checked' : '' ?>> Stage</label>
				<label><input type="radio" name="contrat" value="alternance" <?= $fiche['contrat'] === 'alternance' ? 'checked' : '' ?>> Alternance</label>
			</p>

			<div class="boite">
				<ion-icon name="mail-outline"></ion-icon>
				<span class="texte"><?= htmlspecialchars($fiche['email'] ?? '') ?></span>
				<label><input type="checkbox" name="email_public" <?= $fiche['email_public'] ? 'checked' : '' ?>> Publique</label>
			</div>
			<p class="aide">Sinon, les recruteurs écriront à contact-compiegne@lamanu.fr.</p>

			<label class="boite">
				<ion-icon name="call-outline"></ion-icon>
				<input class="texte" type="tel" name="telephone" value="<?= htmlspecialchars($fiche['telephone'] ?? '') ?>" placeholder="Téléphone">
				<ion-icon name="pencil"></ion-icon>
			</label>

			<label class="boite bio">
				<span><ion-icon name="person"></ion-icon> Bio</span>
				<textarea name="accroche" rows="2"><?= htmlspecialchars($fiche['accroche'] ?? '') ?></textarea>
			</label>

			<label class="boite">
				<ion-icon name="link"></ion-icon>
				<input class="texte" type="url" name="portfolio_url" value="<?= htmlspecialchars($fiche['portfolio_url'] ?? '') ?>" placeholder="Lien portfolio">
				<ion-icon name="pencil"></ion-icon>
			</label>

			<details>
				<summary>Compétences & logiciels</summary>
				<div class="chips">
					<?php foreach ($competences as $c) { ?>
						<label class="chip">
							<input type="checkbox" name="competences[]" value="<?= $c['id'] ?>" <?= isset($mesCompetences[$c['id']]) ? 'checked' : '' ?>>
							<span><?= htmlspecialchars($c['nom']) ?></span>
						</label>
					<?php } ?>
				</div>
				<input type="text" name="nouvelle_competence" placeholder="+ Ajouter une compétence">

				<div class="chips">
					<?php foreach ($logiciels as $l) { ?>
						<label class="chip">
							<input type="checkbox" name="logiciels[]" value="<?= $l['id'] ?>" <?= isset($mesLogiciels[$l['id']]) ? 'checked' : '' ?>>
							<span><?= htmlspecialchars($l['nom']) ?></span>
						</label>
					<?php } ?>
				</div>
				<input type="text" name="nouveau_logiciel" placeholder="+ Ajouter un logiciel">
			</details>

			<button class="btn btn-rose" type="submit">Enregistrer</button>

		<?php } else { ?>
			<div class="ligne">
				<span class="specialite"><?= htmlspecialchars($fiche['specialite_nom']) ?></span>
				<span class="statut <?= $fiche['statut'] ?>">
					<ion-icon name="<?= STATUTS[$fiche['statut']]['icone'] ?>"></ion-icon>
					<?= STATUTS[$fiche['statut']]['label'] ?>
				</span>
			</div>

			<p class="contrat"><ion-icon name="search"></ion-icon> Recherche : <?= ucfirst($fiche['contrat']) ?></p>

			<?php if ($fiche['email_public']) { ?>
				<a class="boite" href="mailto:<?= htmlspecialchars($fiche['email']) ?>"><ion-icon name="mail-outline"></ion-icon> <?= htmlspecialchars($fiche['email']) ?></a>
			<?php } else { ?>
				<a class="boite" href="mailto:contact-compiegne@lamanu.fr"><ion-icon name="mail-outline"></ion-icon> contact-compiegne@lamanu.fr</a>
			<?php } ?>

			<div class="boite bio">
				<span><ion-icon name="person"></ion-icon> Bio</span>
				<?= htmlspecialchars($fiche['accroche'] ?? '') ?>
			</div>

			<?php if ($fiche['portfolio_url']) { ?>
				<a class="boite" href="<?= htmlspecialchars($fiche['portfolio_url']) ?>" target="_blank"><ion-icon name="link"></ion-icon> Lien portfolio</a>
			<?php } ?>

			<div class="chips">
				<?php foreach ($mesCompetences as $nom) { ?>
					<span class="chip"><span><?= htmlspecialchars($nom) ?></span></span>
				<?php } ?>
				<?php foreach ($mesLogiciels as $nom) { ?>
					<span class="chip"><span><?= htmlspecialchars($nom) ?></span></span>
				<?php } ?>
			</div>

			<form method="post" action="/slides">
				<input type="hidden" name="id" value="<?= $fiche['id'] ?>">
				<?php if ($garde) { ?>
					<button class="btn btn-contour" name="coeur">♥ Retirer de mon historique</button>
				<?php } else { ?>
					<button class="btn btn-contour" name="coeur">♡ Garder ce profil</button>
				<?php } ?>
			</form>
		<?php } ?>

	</div>

	<div class="contenu bloc-projets">
		<h2 class="bricolage-grotesque rond-titre"><?= $moi ? 'Mes projets' : 'Ses projets' ?></h2>
		<div class="mini-projets">
			<span class="rond rond-pc rose pr-pc-rond3"></span>
			<?php foreach ($projets as $p) { ?>
				<article class="mini-projet">
					<img src="/assets/<?= $p['image'] ?>" onerror="this.src='/assets/img/projet-defaut.svg'" alt="">
					<div class="infos">
						<div class="entete">
							<h3><?= htmlspecialchars($p['titre']) ?></h3>

							<?php if ($p['membres']) { ?>
								<button class="groupe" type="button" popovertarget="groupe-<?= $p['id'] ?>">
									<?php foreach ($p['membres'] as $i => $m) { ?>
										<?php if ($i < 3) { ?>
											<img src="/assets/<?= $m['photo'] ?>" onerror="this.src='/assets/img/profil-defaut.svg'" alt="">
										<?php } ?>
									<?php } ?>
									<?php if (count($p['membres']) > 3) { ?>
										<ion-icon name="person-add"></ion-icon>
									<?php } ?>
								</button>

								<div class="popup" id="groupe-<?= $p['id'] ?>" popover>
									<p>Projet de groupe</p>
									<?php foreach ($p['membres'] as $m) { ?>
										<a href="/profil?id=<?= $m['id'] ?>">
											<img src="/assets/<?= $m['photo'] ?>" onerror="this.src='/assets/img/profil-defaut.svg'" alt="">
											<?= htmlspecialchars($m['prenom'] . ' ' . $m['nom']) ?>
										</a>
									<?php } ?>
								</div>
							<?php } ?>
						</div>
						<small><?= $p['date_projet'] ?></small>
						<p><?= htmlspecialchars($p['accroche'] ?? '') ?></p>
						<?php if ($p['lien_portfolio']) { ?>
							<a href="<?= htmlspecialchars($p['lien_portfolio']) ?>" target="_blank">Lien portfolio</a>
						<?php } ?>
					</div>
				</article>
			<?php } ?>
		</div>

		<?php if ($moi) { ?>
			<a class="btn" href="/etudiant/projets">Gérer mes projets</a>
			<a class="btn btn-contour" href="/deconnexion">Déconnexion</a>
		<?php } ?>
	</div>
</section>

<?php if ($moi) { ?>
	</form>
<?php } ?>

<?php
render('default', true, [
	'title' => $fiche['prenom'] . ' ' . $fiche['nom'],
	'css' => ['espace', 'profil'],
	'content' => ob_get_clean(),
]);
?>
