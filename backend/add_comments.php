<?php
require_once 'pdo.php';
require_once 'dbmongo.php';


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$emailLoggato = $_SESSION['email'] ?? null;
if (!$emailLoggato) {
    header("Location: ../login.php");
    exit;
}

try {
    $pdo = getPDO();

    $testo = trim($_POST['testo'] ?? '');
    $nomeProgetto = $_POST['progetto'] ?? '';
    $utente = $_POST['utente'] ?? $emailLoggato;

    if (!empty($testo) && !empty($nomeProgetto) && !empty($utente)) {

        $res = $pdo->prepare("CALL CreateComment(:testo, :progetto, :utente)");
        $res->bindValue(':testo', $testo);
        $res->bindValue(':progetto', $nomeProgetto);
        $res->bindValue(':utente', $utente);
        $res->execute();

        logAction($emailLoggato, 'add comment', [
            'project' => $nomeProgetto,
            'comment' => $testo
        ]);

        $res->closeCursor();

    }

    header("Location: ../details.php?progetto=" . urlencode($nomeProgetto));
    exit;

} catch (PDOException $e) {
    die("Errore nell' inserimento del commento: " . $e->getMessage());
}