<?php


function getPersonnages($pdo) {
    return $pdo->query("SELECT * FROM personnages")->fetchAll();
}

function getArmes($pdo) {
    return $pdo->query("SELECT * FROM armes")->fetchAll();
}

function getPieces($pdo) {
    return $pdo->query("SELECT * FROM pieces")->fetchAll();
}

function getNomPersonnage($pdo, $id) {
    $requete = $pdo->prepare("SELECT nom_personnage FROM personnages WHERE id_personnage = :id");
    $requete->execute([':id' => $id]);
    return $requete->fetchColumn();
}

function getNomArme($pdo, $id) {
    $requete = $pdo->prepare("SELECT nom_arme FROM armes WHERE id_arme = :id");
    $requete->execute([':id' => $id]);
    return $requete->fetchColumn();
}

function getNomPiece($pdo, $id) {
    $requete = $pdo->prepare("SELECT nom_piece FROM pieces WHERE id_piece = :id");
    $requete->execute([':id' => $id]);
    return $requete->fetchColumn();
}

function getIdPieceParNom($pdo, $nom) {
    $requete = $pdo->prepare("SELECT id_piece FROM pieces WHERE nom_piece = :nom");
    $requete->execute([':nom' => $nom]);
    return $requete->fetchColumn();
}


function personnageAuHasard($pdo) {
    return $pdo->query("SELECT id_personnage FROM personnages ORDER BY RANDOM() LIMIT 1")->fetchColumn();
}

function armeAuHasard($pdo) {
    return $pdo->query("SELECT id_arme FROM armes ORDER BY RANDOM() LIMIT 1")->fetchColumn();
}

function pieceAuHasard($pdo) {
    return $pdo->query("SELECT id_piece FROM pieces ORDER BY RANDOM() LIMIT 1")->fetchColumn();
}


function porteExiste($pdo, $a, $b) {
    $requete = $pdo->prepare(
        "SELECT COUNT(*) FROM portes
         WHERE (id_piece1 = :a1 AND id_piece2 = :b1)
            OR (id_piece1 = :b2 AND id_piece2 = :a2)"
    );
    $requete->execute([':a1' => $a, ':b1' => $b, ':b2' => $b, ':a2' => $a]);
    return $requete->fetchColumn() > 0;
}

function getVoisines($pdo, $idPiece) {
    $requete = $pdo->prepare(
        "SELECT p.id_piece, p.nom_piece
         FROM pieces p
         JOIN portes d ON (d.id_piece1 = :id1 AND d.id_piece2 = p.id_piece)
                       OR (d.id_piece2 = :id2 AND d.id_piece1 = p.id_piece)
         ORDER BY p.nom_piece"
    );
    $requete->execute([':id1' => $idPiece, ':id2' => $idPiece]);
    return $requete->fetchAll();
}