<?php ob_start() ?>
<section class="cvtech">
	<div class="cvtech__head">
		<p class="blue bricolage-grotesque">Nos étudiants</p>
		<div class="cvtech__filters">
			<div class="blue manrope cvtech__filter">B1</div>
			<div class="blue manrope cvtech__filter">B2</div>
			<div class="blue manrope cvtech__filter">Designer</div>
			<div class="blue manrope cvtech__filter">Développeur</div>
			<div class="blue manrope cvtech__filter">Marketing</div>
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
</section>
<script src="../assets/js/cvteck.js"></script>
<?php
render('default', true, [
	'title' => 'Cv teck',
	'css' => ['cvteck'],
	'content' => ob_get_clean(),
]);
?>