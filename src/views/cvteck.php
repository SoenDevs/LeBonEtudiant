<?php ob_start() ?>
<section class="cvtech">
	<div class="cvtech__head">
		<p class="blue bricolage-grotesque">Nos étudiants</p>
		<ion-icon class="blue" name="filter-circle"></ion-icon>
	</div>
	<div class="cvtech__students">
		<div class="cvtech__student">
			<img src="" alt="">
			<div>
				<p></p>
				<div></div>
			</div>
			<div>
				<div></div>
				<div></div>
			</div>
			<p></p>
		</div>
		<div class="cvtech__student"></div>
		<div class="cvtech__student"></div>
		<div class="cvtech__student"></div>
	</div>
</section>
<?php
render('default', true, [
	'title' => 'Cv teck',
	'css' => ['cvteck'],
	'content' => ob_get_clean(),
]);
?>