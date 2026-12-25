<?php

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function lireFormulaire() {
    return [
        'intitule' => trim($_POST['intitule'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'categorie' => trim($_POST['categorie'] ?? ''),
        'nom_formateur' => trim($_POST['nom_formateur'] ?? ''),
        'niveau' => trim($_POST['niveau'] ?? ''),
        'duree_heures' => trim($_POST['duree_heures'] ?? ''),
        'prix' => trim($_POST['prix'] ?? ''),
        'date_debut' => trim($_POST['date_debut'] ?? ''),
        'nombre_places' => trim($_POST['nombre_places'] ?? ''),
        'image' => trim($_POST['image'] ?? ''),
        'statut' => trim($_POST['statut'] ?? 'Disponible')
    ];
}

function valider($data) {
    $erreurs = [];

    if (strlen($data['intitule']) < 2 || strlen($data['intitule']) > 150) {
        $erreurs[] = "Le titre doit contenir entre 2 et 150 caractères.";
    }

    if ($data['description'] === '') {
        $erreurs[] = "La description est obligatoire.";
    }

    if (!in_array($data['categorie'], ['Développement Web', 'Design', 'Marketing Digital', 'Data', 'Management'], true)) {
        $erreurs[] = "La catégorie est invalide.";
    }

    if ($data['nom_formateur'] === '') {
        $erreurs[] = "Le formateur est obligatoire.";
    }

    if (!in_array($data['niveau'], ['Débutant', 'Intermédiaire', 'Avancé'], true)) {
        $erreurs[] = "Le niveau est invalide.";
    }

    if (filter_var($data['duree_heures'], FILTER_VALIDATE_INT) === false || $data['duree_heures'] < 1) {
        $erreurs[] = "La durée doit être supérieure à 0.";
    }

    if (!is_numeric($data['prix']) || $data['prix'] < 0) {
        $erreurs[] = "Le prix est invalide.";
    }

    $date = DateTime::createFromFormat('Y-m-d', $data['date_debut']);
    if (!$date || $date->format('Y-m-d') !== $data['date_debut']) {
        $erreurs[] = "La date est invalide.";
    }

    if (filter_var($data['nombre_places'], FILTER_VALIDATE_INT) === false || $data['nombre_places'] < 0) {
        $erreurs[] = "Le nombre de places est invalide.";
    }

    if (strlen($data['image']) > 500) {
        $erreurs[] = "L'adresse de l'image est trop longue.";
    }

    if (!in_array($data['statut'], ['Disponible', 'Complet', 'Annulé'], true)) {
        $erreurs[] = "Le statut est invalide.";
    }

    return $erreurs;
}
