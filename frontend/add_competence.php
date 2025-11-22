<?php
session_start();

require_once '../backend/pdo.php';

$pdo = getPDO();
$res = $pdo->prepare("CALL GetCompetence()");
$res->execute();
$competenze = $res->fetchAll(PDO::FETCH_ASSOC);
$res->closeCursor();

?>

<!DOCTYPE html>
<html lang="it">
<head>
    <?php include 'head.php'; ?>
    <link rel="stylesheet" href="styles/create_project.css">
    <link rel="stylesheet" href="styles/competences.css">
    <title>Crea Progetto</title>
</head>
<body>
<?php include 'navbar.php'; ?>
<main>
    <h1><i class="fas fa-book title-icon"></i>Gestione Competenze</h1>

    <h2>Competenze esistenti</h2>
    <?php if (empty($competenze)): ?>
        <p><em>Non ci sono competenze</em></p>
    <?php else: ?>
        <ul class="ul-lists">
            <?php foreach ($competenze as $comp): ?>
                <li><?= htmlspecialchars($comp['nome']) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <h2>Aggiungi nuova competenza</h2>
    <form class="form-competenze" method="post" action="../backend/add_competence.php">
        <div class="formGroup">
            <label for="nome">Nome competenza:</label>
            <input type="text" id="nome" name="nome" required>
        </div>
        <button class="btnSubmit" type="submit"><i class="fas fa-plus"></i>Aggiungi</button>
    </form>
</main>
</body>
</html>
