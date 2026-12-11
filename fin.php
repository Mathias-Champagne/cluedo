<?php
session_start();
require __DIR__ . '/connexion.php';
require __DIR__ . '/fonctions.php';

if (empty($_SESSION['gagne'])) {
    header('Location: Partie.php');
    exit;
}

$nomPerso = getNomPersonnage($pdo, $_SESSION['solution_perso']);
$nomArme = getNomArme($pdo, $_SESSION['solution_arme']);
$nomPiece = getNomPiece($pdo, $_SESSION['solution_piece']);
$nbPieces = count($_SESSION['pieces_visitees']);
$nbHypotheses = (int) $_SESSION['nb_hypotheses'];
$historique = $_SESSION['historique'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cluedo - Victoire</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="contenu">
        <h1>Bravo, tu as prouvé ton innocence !</h1>

        <p>
            Le crime a été commis par <strong><?= htmlspecialchars($nomPerso) ?></strong>
            avec <strong><?= htmlspecialchars($nomArme) ?></strong>
            dans <strong><?= htmlspecialchars($nomPiece) ?></strong>.
        </p>

        <p>Pièces visitées : <?= $nbPieces ?></p>
        <p>Hypothèses réalisées : <?= $nbHypotheses ?></p>

        <h3>Récapitulatif de tes coups</h3>
        <div class="liste-choix">
            <ol>
                <?php foreach ($historique as $coup) : ?>
                    <li><?= htmlspecialchars($coup) ?></li>
                <?php endforeach; ?>
            </ol>
        </div>

        <p><a class="bouton" href="choix_perso.php">Rejouer une partie</a></p>
        <p><a class="bouton" href="index.php">Retour à l'accueil</a></p>
    </div>
</body>
</html>