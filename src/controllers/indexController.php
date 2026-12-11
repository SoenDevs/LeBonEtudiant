<?php

$proj = new Models\Projet();

render('index', false, [
    'projects' => $proj->getRandomProjects(),
]);
