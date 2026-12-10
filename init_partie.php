<?php
session_start();
require __DIR__ . '/connexion.php';
require __DIR__ . '/fonctions.php';

if (!isset($_POST['perso'])) {
    header('Location: choix_perso.php');
    exit;}

$idPerso = (int) $_POST['perso'];
if (getNomPersonnage($pdo, $idPerso) === false) {
    header('Location: choix_perso.php');
    exit;
}

$idHall = getIdPieceParNom($pdo, 'Hall');
if ($idHall === false) {
    die("La pièce « Hall » est introuvable dans la base de données.");
}
$idHall = (int) $idHall;

$_SESSION = [];
$_SESSION['perso_joueur'] = $idPerso;

$_SESSION['solution_perso'] = (int) personnageAuHasard($pdo);
$_SESSION['solution_arme'] = (int) armeAuHasard($pdo);
$_SESSION['solution_piece'] = (int) pieceAuHasard($pdo);

$_SESSION['piece_actuelle'] = $idHall;
$_SESSION['pieces_visitees'] = [$idHall];
$_SESSION['nb_hypotheses'] = 0;
$_SESSION['derniere_piece_hyp'] = null;
$_SESSION['historique'] = [];

header('Location: Partie.php');
exit;