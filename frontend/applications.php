<?php
session_start();
require_once '../backend/applications.php';

$pdo = getPDO();
if (!isset($_SESSION['email'])) {
    die("Errore: utente non loggato.");
}

$emailCreator = $_SESSION['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accept'])) {
    $emailUtente = $_POST['emailUtente'];
    $idProfilo = $_POST['idProfilo'];
    $nomeProgetto = $_POST['nomeProgetto'];
    $res = accettaCandidatura($pdo, $emailUtente, $idProfilo, $nomeProgetto);
    header("Location: applications.php");
    exit;
}

$applications = getCandidaturaCreator($pdo, $emailCreator);

$grouped = [];
foreach ($applications as $app) {
    $grouped[$app['progetto']][] = $app;
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <?php include 'head.php'; ?>
    <link rel="stylesheet" href="styles/applications.css">
    <title>Candidature</title>
</head>
<body>
<?php include 'navbar.php'; ?>
<main class="fade">
    <h1><i class="fas fa-user-plus title-icon"></i> Candidature ricevute</h1>

    <?php if (empty($grouped)): ?>
        <p>Nessuna candidatura in attesa.</p>
    <?php endif; ?>

    <div class="progetti-container">
        <?php foreach ($grouped as $progetto => $candidature): ?>
            <div class="progetto-block">
                <h2>Progetto: <?= htmlspecialchars($progetto) ?></h2>
                <div class="candidature-wrapper">
                    <?php foreach ($candidature as $c): ?>
                        <div class="candidatura-card">
                            <p><strong>Candidato:</strong> <?= htmlspecialchars($c['candidato']) ?></p>
                            <p><strong>Profilo:</strong> <?= htmlspecialchars($c['profilo']) ?></p>
                            <p><strong>Stato:</strong> <?= htmlspecialchars($c['stato_candidatura']) ?></p>
                            <form method="post" class="accept-form">
                                <input type="hidden" name="emailUtente"
                                       value="<?= htmlspecialchars($c['emailUtente']) ?>">
                                <input type="hidden" name="idProfilo" value="<?= htmlspecialchars($c['idProfilo']) ?>">
                                <input type="hidden" name="nomeProgetto"
                                       value="<?= htmlspecialchars($c['progetto']) ?>">
                                <button type="submit" class="btnSubmit" name="accept">Accetta</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        <?php endforeach; ?>
    </div>
</main>

</body>
</html>
