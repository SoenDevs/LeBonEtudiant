<?php
$projetModel = new Models\Projet();
$projects = [];

foreach ($projetModel->getRandomProjects() as $p) {
	$projet = new Models\Projet();
	try {
		$projet->setId($p['id']);
	} catch (Exception $e) {
		continue;
	}
	$p['membres'] = $projet->getMembres();
	$projects[] = $p;
}

render('index', false, [
	'projects' => $projects,
]);
