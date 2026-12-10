<?php
require __DIR__ . '/connexion.php';
require __DIR__ . '/fonctions.php';

$personnages = getPersonnages($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cluedo - Choix du personnage</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="contenu">
        <h1>Choisis ton personnage</h1>

        <form method="post" action="init_partie.php">
            <div class="liste-choix">
                <?php foreach ($personnages as $perso) : ?>
                    <p>
                        <label>
                            <input type="radio" name="perso" value="<?= (int) $perso['id_personnage'] ?>" required>
                            <?= htmlspecialchars($perso['nom_personnage']) ?>
                        </label>
                    </p>
                <?php endforeach; ?>
            </div>
            <p><button type="submit" class="bouton">Commencer la partie</button></p>
        </form>

        <a class="bouton" href="index.php">Retour à l'accueil</a>
    </div>
</body>
</html>