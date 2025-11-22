<?php
session_start();
require_once '../backend/pdo.php';
require_once '../backend/get_project_data.php';

$pdo = getPDO();

$nomeProgetto = $_GET['progetto'] ?? '';
if (!$nomeProgetto) {
    die("progetto non specificato.");
}

$componenti = getComponentiProgetto($nomeProgetto);

?>

<!DOCTYPE html>
<html lang="it">
<head>
    <?php include 'head.php'; ?>
    <link rel="stylesheet" href="styles/create_project.css">
    <link rel="stylesheet" href="styles/create_component.css">
    <title>Aggiungi Componenti</title>
</head>
<body>
<?php include 'navbar.php'; ?>
<main>

    <div class="add-component">
        <h1><i class="fas fa-microchip title-icon"></i> Aggiungi componenti</h1>

        <h2>Componenti esistenti</h2>
        <?php if (empty($componenti)): ?>
            <p><em>Nessuna componente inserita</em></p>
        <?php else: ?>
            <ul class="ul-lists components">
                <?php foreach ($componenti as $c): ?>
                    <li>
                        <strong><?= htmlspecialchars($c['nome']) ?></strong> -
                        Prezzo: <?= number_format($c['prezzo'], 2, ',', '.') ?> € -
                        Quantità: <?= (int)$c['quantita'] ?><br>
                        <?= htmlspecialchars($c['descrizione']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <h2>Aggiungi nuova componente</h2>
        <form method="post" action="../backend/add_component.php?progetto=<?= urlencode($nomeProgetto) ?>">
            <div class="formGroup">
                <label for="nomeComp">Nome componente:</label>
                <input type="text" id="nomeComp" name="nomeComp" required>
            </div>

            <div class="formGroup">
                <label for="prezzo">Prezzo (€):</label>
                <input type="number" step="0.01" id="prezzo" name="prezzo" required>
            </div>

            <div class="formGroup">
                <label for="quantita">Quantità:</label>
                <input type="number" id="quantita" name="quantita" min="1" value="1" required>
            </div>

            <div class="formGroup">
                <label for="descrizione">Descrizione:</label>
                <textarea id="descrizione" name="descrizione" rows="3"></textarea>
            </div>

            <button type="submit" class="btnSubmit"><i class="fas fa-plus"></i>Aggiungi componente</button>
        </form>

        <button type="button" class="btnSubmit end" onclick="window.location.href='projects.php'"><i
                    class="fas fa-check"></i>Fine
        </button>
    </div>
</main>
</body>
</html>
