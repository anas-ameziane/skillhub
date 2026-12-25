<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

$formation = lireFormulaire();
$erreurs = valider($formation);

if (empty($erreurs)) {
    $sql = "INSERT INTO formations
        (intitule, description, categorie, nom_formateur, niveau,
        duree_heures, prix, date_debut, nombre_places, image, statut)
        VALUES
        (:intitule, :description, :categorie, :nom_formateur, :niveau,
        :duree_heures, :prix, :date_debut, :nombre_places, :image, :statut)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($formation);

    header('Location: index.php?success=ajout');
    exit;
}

require __DIR__ . '/form.php';
