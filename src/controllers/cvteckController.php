<?php
$etudiant = new Models\Etudiant();

$pageActuelle = isset($_GET['page']) ? $_GET['page'] : 1;
if ($pageActuelle < 1) {
    $pageActuelle = 1;
}

$niveau = isset($_GET['niveau']) ? htmlspecialchars($_GET['niveau']) : '';
$specialite = isset($_GET['specialite']) ? htmlspecialchars($_GET['specialite']) : '';
$contrat = isset($_GET['contrat']) ? htmlspecialchars($_GET['contrat']) : '';

render('cvteck', false, [
    'fiches' => $etudiant->getBypage(8, ($pageActuelle - 1) * 8, $niveau, $specialite, $contrat),
    'pageActuelle' => $pageActuelle,
    'totalPages' => round($etudiant->getTotalPage($niveau, $specialite, $contrat)),
    'niveau' => $niveau,
    'specialite' => $specialite,
    'contrat' => $contrat,
]);
