<?php
require_once '../backend/get_project_data.php';
require_once '../backend/pdo.php';
require_once '../backend/get_projects.php';

$nomeProgetto = $_GET['progetto'] ?? '';
if (!$nomeProgetto) {
    die("Errore: progetto non specificato.");
}

$pdo = getPDO();
$rewards = getRewardProgetto($pdo, $nomeProgetto);
$tipo = isHardware($nomeProgetto) ? 'hardware' : 'altro';

?>
<!DOCTYPE html>
<html lang="it">
<head>
    <?php include 'head.php'; ?>
    <link rel="stylesheet" href="styles/create_project.css">
    <link rel="stylesheet" href="styles/create_reward.css">
    <title>Crea Reward</title>
</head>
<body>
<?php include 'navbar.php'; ?>
<main class="fade">
    <h1><i class="fas fa-gift title-icon"></i>Associa delle reward al tuo progetto</h1>
    <h3>Vai alla sezione successiva una volta terminato</h3>
    <form action="../backend/create_reward.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="nomeProgetto" value="<?= htmlspecialchars($nomeProgetto) ?>">

        <div class="formGroup">
            <label for="descReward">Descrizione:</label>
            <input type="text" name="descReward" id="descReward" required>

            <label for="photoReward">Seleziona foto:</label>
            <input type="file" name="photoReward" id="photoReward" accept="image/*" required>
        </div>

        <button type="submit" class="btnSubmit"><i class="fas fa-gift"></i> Inserisci reward</button>
    </form>

    <?php if (!empty($rewards)): ?>
        <h2>Rewards inserite</h2>
        <ul class="rewardList">
            <?php foreach ($rewards as $r): ?>
                <li class="rewardItem">
                    <strong><?= htmlspecialchars($r['descrizione']) ?></strong>
                    <?php if (!empty($r['url'])): ?>
                        <img src="data:image/jpeg;base64,<?= $r['url'] ?>" alt="Reward" class="rewardImg">
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($tipo === 'hardware'): ?>
        <button type="button" class="btnSubmit"
                onclick="window.location.href='add_component.php?progetto=<?= urlencode($nomeProgetto) ?>'">
            <i class="fas fa-microchip"></i> Aggiungi Componenti
        </button>
    <?php else: ?>
        <button type="button" class="btnSubmit"
                onclick="window.location.href='add_profiles.php?progetto=<?= urlencode($nomeProgetto) ?>'">
            <i class="fas fa-brain"></i> Aggiungi Profili
        </button>
    <?php endif; ?>
</main>
</body>
</html>
