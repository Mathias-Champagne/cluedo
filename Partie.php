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

if (isset($_GET['piece'])) {
    $demande = (int) $_GET['piece'];
    $actuelle = (int) $_SESSION['piece_actuelle'];

    if ($demande !== $actuelle) {
        if (porteExiste($pdo, $actuelle, $demande)) {
            $_SESSION['piece_actuelle'] = $demande;

            if (!in_array($demande, $_SESSION['pieces_visitees'])) {
                $_SESSION['pieces_visitees'][] = $demande;
            }

            $_SESSION['historique'][] = "Déplacement vers : " . getNomPiece($pdo, $demande);
        } else {
            $_SESSION['message'] = "Tu ne peux pas aller dans cette pièce depuis ici : il n'y a pas de porte.";
        }
    }

    header('Location: Partie.php');
    exit;
}

$idPiece = (int) $_SESSION['piece_actuelle'];
$nomPiece = getNomPiece($pdo, $idPiece);
$nomJoueur = getNomPersonnage($pdo, $_SESSION['perso_joueur']);
$voisines = getVoisines($pdo, $idPiece);
$personnages = getPersonnages($pdo);
$armes = getArmes($pdo);
$pieces = getPieces($pdo);

$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cluedo - <?= htmlspecialchars($nomPiece) ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="contenu">
        <h1>Cluedo</h1>
        <p>
            Tu es : <strong><?= htmlspecialchars($nomJoueur) ?></strong><br>
            Hypothèses faites : <?= (int) $_SESSION['nb_hypotheses'] ?>
            | Pièces visitées : <?= count($_SESSION['pieces_visitees']) ?>
        </p>

        <?php if ($message !== null) : ?>
            <p class="message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <h2>Tu es dans : <?= htmlspecialchars($nomPiece) ?></h2>

        <h3>Aller dans une pièce voisine</h3>
        <?php foreach ($voisines as $voisine) : ?>
            <a class="bouton" href="Partie.php?piece=<?= (int) $voisine['id_piece'] ?>">
                <?= htmlspecialchars($voisine['nom_piece']) ?>
            </a>
        <?php endforeach; ?>

        <h3>Formuler une hypothèse</h3>
        <form method="post" action="hypothese.php" onsubmit="return confirm('Valider cette hypothèse ?');">
            <p>
                Le coupable :
                <select name="personnage" required>
                    <option value=""> Choisir </option>
                    <?php foreach ($personnages as $perso) : ?>
                        <option value="<?= (int) $perso['id_personnage'] ?>"><?= htmlspecialchars($perso['nom_personnage']) ?></option>
                    <?php endforeach; ?>
                </select>
            </p>
            <p>
                L'arme :
                <select name="arme" required>
                    <option value=""> Choisir </option>
                    <?php foreach ($armes as $arme) : ?>
                        <option value="<?= (int) $arme['id_arme'] ?>"><?= htmlspecialchars($arme['nom_arme']) ?></option>
                    <?php endforeach; ?>
                </select>
            </p>
            <p>
                La pièce du crime :
                <select name="piece" required>
                    <option value=""> Choisir </option>
                    <?php foreach ($pieces as $unePiece) : ?>
                        <option value="<?= (int) $unePiece['id_piece'] ?>"><?= htmlspecialchars($unePiece['nom_piece']) ?></option>
                    <?php endforeach; ?>
                </select>
            </p>
            <button type="submit" class="bouton">Faire l'hypothèse</button>
        </form>

        <p><a class="bouton" href="choix_perso.php">Abandonner et recommencer</a></p>
    </div>
</body>
</html>