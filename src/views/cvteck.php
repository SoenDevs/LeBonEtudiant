<?php ob_start() ?>
<section class="cvtech">
	<svg class="absolute party1" xmlns="http://www.w3.org/2000/svg" width="400" height="122" viewBox="0 0 315 122" fill="none">
		<path d="M-0.0234142 107.311C-0.0234142 107.311 68.8516 150.63 105.949 68.3347C106.327 67.4887 106.686 66.641 107.034 65.7816C109.776 59.0525 137.184 -0.605667 204.663 37.5627C209.065 40.0517 213.619 42.2681 218.34 44.0819C236.338 50.9593 286.559 67.5402 311.263 3.00082" stroke-width="6" stroke-miterlimit="10" stroke-linecap="round" stroke="#DF2C88" />
	</svg>
	<svg class="absolute party2" xmlns="http://www.w3.org/2000/svg" width="300" height="204" viewBox="0 0 230 204" fill="none">
		<path d="M3.0008 5.73785C3.0008 5.73785 85.2239 -18.2138 92.3973 75.5696C92.4668 76.5325 92.5191 77.4921 92.555 78.4599C92.8588 86.0448 98.5595 154.178 177.614 135.028C182.771 133.78 187.98 132.85 193.21 132.376C213.135 130.604 267.817 128.295 269.172 200.582" stroke-width="6" stroke-miterlimit="10" stroke-linecap="round" stroke="#50B9A8" />
	</svg>
	<div class="cvtech__head">
		<p class="blue bricolage-grotesque">Nos étudiants</p>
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
							<p class="manrope"><?= $fiche['prenom'] . ' ' . $fiche['nom'] ?></p>
							<div class="manrope cvtech__year"><?= $fiche['niveau'] ?></div>
						</div>
						<div>
							<div class="manrope cvtech__spe" style="background-color: <?= $fiche['specialite_couleur'] ?>;"><?= $fiche['specialite_nom'] == "Développement Web" ? "Développeur" : ($fiche['specialite_nom'] == "Marketing Digital" ? "Marketing" : "Designer") ?></div>
							<div class="manrope cvtech__<?= $fiche['statut'] ?>"><?= ucfirst(str_replace("_", " ", $fiche['statut'])) ?></div>
						</div>
						<p class="manrope"><?= $fiche['accroche'] ?></p>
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