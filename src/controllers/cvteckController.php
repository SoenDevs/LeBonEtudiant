<?php
$etudiant = new Models\Etudiant();

render('cvteck', false, [
    'fiches' => $etudiant->getAll(),
]);
