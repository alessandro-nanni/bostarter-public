<?php
require_once '../backend/get_user.php';
require_once '../backend/get_project_data.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$emailLoggato = $_SESSION['email'] ?? null;
if (!$emailLoggato) {
    header("Location: login.php");
    exit;
}


$pdo = getPDO();
$userInfo = getDatiUser($pdo, $emailLoggato);


$isCreator = isCreator();
$nrProgetti = 0;
$affidabilita = null;
if ($isCreator) {
    $res = $pdo->prepare("SELECT nrProgetti, affidabilita FROM creator WHERE email = :email");
    $res->bindValue(':email', $emailLoggato);
    $res->execute();
    $creatorData = $res->fetch(PDO::FETCH_ASSOC);

    if ($creatorData) {
        $nrProgetti = $creatorData['nrProgetti'];
        $affidabilita = round($creatorData['affidabilita'] * 100, 2);
    }
}

$rewards = getRewardUtente($pdo, $emailLoggato);

$res = $pdo->prepare("CALL GetUserApply(:email)");
$res->bindValue(':email', $emailLoggato);
$res->execute();
$candidature = $res->fetchAll(PDO::FETCH_ASSOC);
$res->closeCursor();
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <?php include 'head.php'; ?>
    <link rel="stylesheet" href="styles/profile.css">
    <link rel="stylesheet" href="styles/create_reward.css">
    <title>Profilo</title>
</head>
<body>
<?php include 'navbar.php'; ?>
<main class="fade">
    <div class="info">
        <div class="title-div">
            <i class="fas fa-id-badge"></i>
            <h1>I tuoi dati</h1>
        </div>
        <strong><p>Nome:</strong> <?= htmlspecialchars($userInfo['nome']) ?></p>
        <strong><p>Cognome:</strong> <?= htmlspecialchars($userInfo['cognome']) ?></p>
        <strong><p>Email:</strong> <?= htmlspecialchars($userInfo['email']) ?></p>
        <strong><p>Nickname:</strong> <?= htmlspecialchars($userInfo['nickname']) ?></p>
        <strong><p>Anno di nascita:</strong> <?= htmlspecialchars($userInfo['annoNascita']) ?></p>
        <strong><p>Luogo di nascita:</strong> <?= htmlspecialchars($userInfo['luogoNascita']) ?></p>

        <?php if ($isCreator): ?>
            <strong><p>Numero progetti:</strong> <?= $nrProgetti ?></p>
            <strong><p>Affidabilità:</strong> <?= $affidabilita ?>%</p>

        <?php endif; ?>

    </div>

    <div class="sec-info">
        <?php if (!empty($rewards)): ?>
            <div class="rewards">
                <h3><i class="fas fa-gift"></i> Rewards conquistate</h3>
                <ul class="rewardList">
                    <?php foreach ($rewards as $r): ?>
                        <li class="rewardItem" data-reward-id="<?= htmlspecialchars($r['codice']) ?>">
                            <strong><?= htmlspecialchars($r['descrizione']) ?></strong>
                            <?php if (!empty($r['url'])): ?>
                                <img src="data:image/jpeg;base64,<?= $r['url'] ?>" alt="Reward" class="rewardImg">
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="rewards">
                <h3><i class="fas fa-gift"></i> Rewards</h3>
                <p>Non hai nessuna reward.</p>
            </div>
        <?php endif; ?>

        <div class="candidature">
            <h3><i class="fas fa-brain"></i> Candidature accettate</h3>
            <?php if (!empty($candidature)): ?>
                <ul class="candidaturaList">
                    <?php foreach ($candidature as $c): ?>
                        <li class="candidaturaItem">
                            Profilo <strong><?= htmlspecialchars($c['nomeProfilo']) ?></strong> da progetto
                            <?= htmlspecialchars($c['nomeProgetto']) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Non hai candidature accettate</p>
            <?php endif; ?>
        </div>

    </div>
</main>
</body>
</html>
