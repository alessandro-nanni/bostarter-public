<?php
require '../backend/get_stats.php';
$pdo = getPDO();
$topCreator = getTop3Creator($pdo);
$topProject = getTop3Progetti($pdo);
$topFinanciers = getTop3Finanziatori($pdo);
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <?php include 'head.php'; ?>
    <link rel="stylesheet" href="styles/stats.css">
    <title>Statistiche</title>
</head>
<body>
<?php include 'navbar.php'; ?>
<main class="fade">
    <h1><i class="fas fa-chart-bar title-icon"></i> Statistiche</h1>
    <div class="stats-container">
        <div class="stats-div">
            <h2>I migliori creators</h2>
            <small>Creatori con un indice di affidabilità più alto</small>
            <ul>
                <?php foreach ($topCreator as $c): ?>
                    <li>
                        <?= htmlspecialchars($c['nickname']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="stats-div">
            <h2>Progetti quasi al traguardo</h2>
            <small>Progetti che hanno quasi raggiunto il budget</small>
            <ul>
                <?php foreach ($topProject as $p): ?>
                    <li>
                        <?= htmlspecialchars($p['nome']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="stats-div">
            <h2>I migliori finanziatori</h2>
            <small>Gli utenti che hanno finanziato di più</small>
            <ul>
                <?php foreach ($topFinanciers as $f): ?>
                    <li>
                        <?= htmlspecialchars($f['nickname']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</main>

</body>
</html>
