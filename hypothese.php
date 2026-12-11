<?php
session_start();
require __DIR__ . '/connexion.php';
require __DIR__ . '/fonctions.php';

if (!isset($_SESSION['piece_actuelle'])) {
    header('Location: index.php');
    exit;
}
if (!empty($_SESSION['gagne'])) {
    header('Location: fin.php');
    exit;
}
if (!isset($_POST['personnage'], $_POST['arme'], $_POST['piece'])) {
    header('Location: Partie.php');
    exit;
}

$idPersoH = (int) $_POST['personnage'];
$idArmeH = (int) $_POST['arme'];
$idPieceH = (int) $_POST['piece'];
$pieceActuelle = (int) $_SESSION['piece_actuelle'];

$nomPersoH = getNomPersonnage($pdo, $idPersoH);
$nomArmeH = getNomArme($pdo, $idArmeH);
$nomPieceH = getNomPiece($pdo, $idPieceH);

if ($nomPersoH === false || $nomArmeH === false || $nomPieceH === false) {
    $_SESSION['message'] = "Hypothèse invalide : choisis un personnage, une arme et une pièce.";
    header('Location: Partie.php');
    exit;
}

if ($_SESSION['derniere_piece_hyp'] !== null && (int) $_SESSION['derniere_piece_hyp'] === $pieceActuelle) {
    $_SESSION['message'] = "Tu ne peux pas faire deux hypothèses de suite dans la même pièce. Déplace-toi d'abord.";
    header('Location: Partie.php');
    exit;
}

$_SESSION['nb_hypotheses']++;
$_SESSION['derniere_piece_hyp'] = $pieceActuelle;
$_SESSION['historique'][] = "Hypothèse dans " . getNomPiece($pdo, $pieceActuelle)
    . " : " . $nomPersoH . " avec " . $nomArmeH . " dans " . $nomPieceH;

$bonPerso = ($idPersoH === (int) $_SESSION['solution_perso']);
$bonneArme = ($idArmeH === (int) $_SESSION['solution_arme']);
$bonnePiece = ($idPieceH === (int) $_SESSION['solution_piece']);

if ($bonPerso && $bonneArme && $bonnePiece) {
    $_SESSION['gagne'] = true;
    header('Location: fin.php');
    exit;
}

$faux = [];
if (!$bonPerso) {
    $faux[] = "Le personnage « " . $nomPersoH . " » n'est pas le coupable.";
}
if (!$bonneArme) {
    $faux[] = "L'arme « " . $nomArmeH . " » n'est pas l'arme du crime.";
}
if (!$bonnePiece) {
    $faux[] = "Le crime n'a pas eu lieu dans la pièce « " . $nomPieceH . " ».";
}

$_SESSION['message'] = $faux[array_rand($faux)];
header('Location: Partie.php');
exit;