<?php
require '../backend/get_project_data.php';
$nomeProgetto = $_GET['progetto'] ?? null;
$successMessage = $_GET['success'] ?? '';
$errorMessage = $_GET['error'] ?? '';
$pdo = getPDO();
$rewards = getRewardProgetto($pdo, $nomeProgetto);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <?php include 'head.php'; ?>
    <link rel="stylesheet" href="styles/finance.css">
    <link rel="stylesheet" href="styles/create_reward.css">
    <title>Finanziamento - Bostarter</title>
</head>
<body>
<?php include 'navbar.php'; ?>

<main class="container fade">
    <?php if ($nomeProgetto): ?>

        <?php if ($successMessage): ?>
            <p style="color:green;"><?= htmlspecialchars($successMessage) ?></p>
        <?php endif; ?>

        <?php if ($errorMessage): ?>
            <p style="color:red;"><?= htmlspecialchars($errorMessage) ?></p>
        <?php endif; ?>

        <form method="post" action="../backend/finance.php">

            <input type="hidden" name="nomeProgetto" value="<?= htmlspecialchars($nomeProgetto) ?>">
            <div class="importo-div">
                <h2 class="title">Effettua finanziamento per: <?= htmlspecialchars($nomeProgetto) ?></h2>
                <label for="importo">Importo (€):</label>
                <input type="number" step="0.01" name="importo" id="importo" required>
            </div>


            <?php if (!empty($rewards)): ?>
                <div class="rewards">
                    <h3><i class="fas fa-gift"></i>Rewards</h3>
                    <ul class="rewardList">
                        <?php foreach ($rewards as $r): ?>
                            <?php $isTaken = isset($r['alreadyTaken']) && $r['alreadyTaken'] == 1; ?>
                            <li class="rewardItem <?= $isTaken ? 'reward-disabled' : '' ?>"
                                data-reward-id="<?= htmlspecialchars($r['codice']) ?>">

                                <strong><?= htmlspecialchars($r['descrizione']) ?></strong>
                                <?php if (!empty($r['url'])): ?>
                                    <img src="data:image/jpeg;base64,<?= $r['url'] ?>" alt="Reward" class="rewardImg">
                                <?php endif; ?>

                                <?php if ($isTaken): ?>
                                    <p class="alreadyTaken">(Già assegnata)</p>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php else: ?>
                <div class="rewards">
                    <h3><i class="fas fa-gift"></i>Rewards</h3>
                    <p>Nessuna reward inserita per questo progetto.</p>
                </div>
            <?php endif; ?>

            <input type="hidden" name="reward" id="rewardInput">


            <button class="btnSubmit" type="submit"><i class="fas fa-hand-holding-usd"></i>Finanzia</button>
        </form>


    <?php else: ?>
        <h2>Errore: progetto non specificato</h2>
    <?php endif; ?>
</main>
<script src="js/selectReward.js"></script>

</body>
</html>
