<?php
require_once '../backend/get_projects.php';
require_once '../backend/get_project_data.php';
require_once '../backend/get_user.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$emailLoggato = $_SESSION['email'] ?? null;

$pdo = getPDO();
$progetto = getUltimoProgetto($pdo);
$expiringproject = getProgettoInScadenza($pdo);

$foto = $progetto ? getPrimaFotoProgetto($pdo, $progetto['nome']) : null;
$foto2 = $expiringproject ? getPrimaFotoProgetto($pdo, $expiringproject['nome']) : null;

if ($emailLoggato) {
    $user = getDatiUser($pdo, $emailLoggato);
} else {
    $user = null;
}

?>
<!DOCTYPE html>
<html lang="it">
<head>
    <?php include 'head.php'; ?>
    <title>Bostarter</title>
</head>
<body>
<?php include 'navbar.php'; ?>

<main class="container fade">
    <div class="header">
        <h2>Dai una forma alla tua idea <i class="fa-solid fa-lightbulb"></i></h2>
        <p><span class="italic">Lancia</span> o <span class="italic">finanzia</span> un <span
                    class="bold">progetto</span></p>
    </div>

    <div class="grid-content">
        <div class="last-project">
            <img src="<?= $foto ?: 'assets/img-project.png' ?>" alt="Foto progetto">
            <div class="last-project-info">
                <h2><i class="fa-solid fa-bolt"></i> Ultimo progetto creato</h2>
                <?php if ($progetto): ?>
                    <h2><?= htmlspecialchars($progetto['nome']) ?></h2>
                    <p><?= htmlspecialchars($progetto['descrizione']) ?></p>
                <?php else: ?>
                    <h2>Nessun progetto disponibile</h2>
                    <p>Crea il tuo primo progetto!</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="expiring">
            <img src="<?= $foto2 ?: 'assets/img-project.png' ?>" alt="Foto progetto">
            <div class="expiring-project-info">
                <h4><i class="fas fa-hourglass-half"></i> Progetto in scadenza</h4>
                <?php if ($expiringproject): ?>
                    <p><?= htmlspecialchars($expiringproject['nome']) ?></p>
                    <small><?= htmlspecialchars($expiringproject['descrizione']) ?></small>
                <?php else: ?>
                    <p>Nessun progetto in scadenza</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="user-info">
            <?php if ($user): ?>
                <small>Accesso effettuato con</small>
                <p>
                    <i class="fa fa-user" id="second-user"></i>
                    <strong><?= htmlspecialchars($user['nickname']) ?></strong>
                </p>
                <small>Trovi la sezione profilo in alto a destra</small>
            <?php else: ?>
                <p><strong>Login non effettuato</strong></p>
            <?php endif; ?>
        </div>

        <div class="credits"><i class="fa fa-info-circle"></i>Piattaforma sviluppata da Manieri Alessio e Nanni
            Alessandro
        </div>
    </div>
</main>

</body>
</html>
