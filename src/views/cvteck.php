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
		<div class="cvtech__student">
			<img src="../assets/img/etudiants/6b1ea6b21aeaa.png" alt="">
			<div class="cvtech__infos">
				<div>
					<p class="manrope">Soen Audran</p>
					<div class="manrope cvtech__year">B2</div>
				</div>
				<div>
					<div class="manrope cvtech__spe">Développeur</div>
					<div class="manrope cvtech__dispo">Disponible</div>
				</div>
				<p class="manrope">Pixel à l’avenir coder la fois un...</p>
			</div>
		</div>
		<div class="cvtech__student"></div>
		<div class="cvtech__student"></div>
		<div class="cvtech__student"></div>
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