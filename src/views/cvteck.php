<?php ob_start() ?>
<div class="decos-pc">
	<svg class="vague-pc cv-pc-haut" viewBox="0 0 980 148" preserveAspectRatio="none" fill="none">
		<path class="rose" d="M0 133C78 141 101 75 140 22L158 0" />
		<path class="rose" d="M268 0C350 52 397 91 476 0" />
		<path class="turquoise" d="M414 0C435 42 465 65 508 65C545 65 575 46 600 30C620 15 637 5 655 0" />
		<path class="turquoise" d="M732 0C779 26 781 54 808 90C856 155 915 156 980 118" />
	</svg>
	<svg class="vague-pc cv-pc-bas" viewBox="0 0 980 200" preserveAspectRatio="none" fill="none">
		<path class="rose" d="M0 41C109 51 98 182 190 194C288 206 389 15 489 200" />
	</svg>
	<span class="rond rond-pc rose cv-pc-rond1"></span>
	<span class="rond rond-pc turquoise cv-pc-rond2"></span>
</div>
<section class="cvtech">
	<?php render('partials/vague', true, ['forme' => 1, 'classe' => 'rose cv-vague1']) ?>
	<?php render('partials/vague', true, ['forme' => 2, 'classe' => 'turquoise cv-vague2']) ?>
	<div class="cvtech__head">
		<p class="blue bricolage-grotesque rond-titre">Nos étudiants</p>
		<div class="cvtech__filters">
			<a href="?niveau=<?= $niveau == 'B1' ? '' : 'B1' ?>&specialite=<?= $specialite ?>&contrat=<?= $contrat ?>" class="manrope cvtech__filter <?= $niveau == 'B1' ? 'cvtech__filter--clicked' : 'blue' ?>">B1</a>
			<a href="?niveau=<?= $niveau == 'B2' ? '' : 'B2' ?>&specialite=<?= $specialite ?>&contrat=<?= $contrat ?>" class="manrope cvtech__filter <?= $niveau == 'B2' ? 'cvtech__filter--clicked' : 'blue' ?>">B2</a>
			<a href="?specialite=<?= $specialite == '1' ? '' : '1' ?>&niveau=<?= $niveau ?>&contrat=<?= $contrat ?>" class="manrope cvtech__filter <?= $specialite == '1' ? 'cvtech__filter--clicked' : 'blue' ?>">Designer</a>
			<a href="?specialite=<?= $specialite == '2' ? '' : '2' ?>&niveau=<?= $niveau ?>&contrat=<?= $contrat ?>" class="manrope cvtech__filter <?= $specialite == '2' ? 'cvtech__filter--clicked' : 'blue' ?>">Développeur</a>
			<a href="?specialite=<?= $specialite == '3' ? '' : '3' ?>&niveau=<?= $niveau ?>&contrat=<?= $contrat ?>" class="manrope cvtech__filter <?= $specialite == '3' ? 'cvtech__filter--clicked' : 'blue' ?>">Marketing</a>
		</div>
	</div>
	<div class="cvtech__students">
		<?php foreach ($fiches as $fiche) { ?>
			<a href="profil?id=<?= $fiche['id'] ?>" style="text-decoration : none; color: black;">
				<div class="cvtech__student">
					<img src="../assets/<?= $fiche['photo'] ?>" onerror="this.src='/assets/img/profil-defaut.svg'" alt="">
					<div class="cvtech__infos">
						<div>
							<p class="manrope"><?= htmlspecialchars($fiche['prenom'] . ' ' . $fiche['nom']) ?></p>
							<div class="manrope cvtech__year"><?= $fiche['niveau'] ?></div>
						</div>
						<div>
							<div class="manrope cvtech__spe" style="background-color: <?= $fiche['specialite_couleur'] ?>;"><?= $fiche['specialite_nom'] == "Développement Web" ? "Développeur" : ($fiche['specialite_nom'] == "Marketing Digital" ? "Marketing" : "Designer") ?></div>
							<div class="manrope cvtech__<?= $fiche['statut'] ?>"><?= ucfirst(str_replace("_", " ", $fiche['statut'])) ?></div>
						</div>
						<p class="manrope"><?= htmlspecialchars($fiche['accroche'] ?? '') ?></p>
					</div>
				</div>
			</a>
		<?php } ?>
	</div>
	<div class="pagination">
		<?php if ($pageActuelle > 1): ?>
			<a href="?page=<?= $pageActuelle - 1 ?>&niveau=<?= $niveau ?>&specialite=<?= $specialite ?>&contrat=<?= $contrat ?>">Page précédente</a>
		<?php endif; ?>

		<span> Page <?= $pageActuelle ?> sur <?= $totalPages ?> </span>

		<?php if ($pageActuelle < $totalPages): ?>
			<a href="?page=<?= $pageActuelle + 1 ?>&niveau=<?= $niveau ?>&specialite=<?= $specialite ?>&contrat=<?= $contrat ?>">Page suivante</a>
		<?php endif; ?>
	</div>
</section>
<?php
render('default', true, [
	'title' => 'Cv teck',
	'css' => ['cvteck'],
	'content' => ob_get_clean(),
]);
?>