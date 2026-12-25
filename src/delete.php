<?php

require_once __DIR__ . '/config/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('ID invalide.');
}
$stmt = $pdo->prepare("DELETE FROM formations WHERE id = ?");
$stmt->execute([$id]);
header('Location: index.php?success=suppression');
exit;
