<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/functions.php';

$stmt = $pdo->query("SELECT * FROM formations ORDER BY id DESC");
$formations = $stmt->fetchAll();

require __DIR__ . '/header.php';

$messages = [
    'ajout' => 'Formation ajoutée avec succès !',
    'modification' => 'Formation modifiée avec succès !',
    'suppression' => 'Formation supprimée avec succès !'
];

$success = $_GET['success'] ?? '';
?>

<?php if (isset($messages[$success])): ?>
    <p class="success"><?= e($messages[$success]) ?></p>
<?php endif; ?>

<a class="btn" href="form.php">Ajouter une formation</a>

<?php if (empty($formations)): ?>
    <p>Aucune formation trouvée.</p>
<?php endif; ?>

<div class="grid">
<?php foreach ($formations as $f): ?>
    <div class="card">
        <?php if (!empty($f['image'])): ?>
            <img src="<?= e($f['image']) ?>" alt="">
        <?php endif; ?>

        <h2><?= e($f['intitule']) ?></h2>
        <p><?= e($f['description']) ?></p>
        <p>Catégorie : <?= e($f['categorie']) ?></p>
        <p>Formateur : <?= e($f['nom_formateur']) ?></p>
        <p>Niveau : <?= e($f['niveau']) ?></p>
        <p>Durée : <?= e($f['duree_heures']) ?> heures</p>
        <p>Prix : <?= e($f['prix']) ?> DH</p>
        <p>Date : <?= e($f['date_debut']) ?></p>
        <p>Places : <?= e($f['nombre_places']) ?></p>
        <p>Statut : <?= e($f['statut']) ?></p>

        <a class="btn" href="edit.php?id=<?= (int)$f['id'] ?>">Modifier</a>

        <form method="POST" action="delete.php" onsubmit="return confirm('Supprimer cette formation ?')">
            <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
            <button type="submit" class="danger">Supprimer</button>
        </form>
    </div>
<?php endforeach; ?>
</div>

</body>
</html>
