<?php ob_start() ?>
<section class="cvtech">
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
               					<p class="manrope"><?= $fiche['prenom'].' '. $fiche['nom'] ?></p>
               					<div class="manrope cvtech__year"><?= $fiche['niveau'] ?></div>
            				</div>
            				<div>
               					<div class="manrope cvtech__spe" style="background-color: <?= $fiche['specialite_couleur'] ?>;"><?= $fiche['specialite_nom'] == "Développement Web" ? "Développeur" : ($fiche['specialite_nom'] == "Marketing Digital" ? "Marketing" : "Designer" ) ?></div>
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