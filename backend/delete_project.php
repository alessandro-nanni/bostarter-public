<?php
require_once 'get_projects.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$emailLoggato = $_SESSION['email'] ?? null;
$nomeProgetto = $_POST['progetto'] ?? null;

if (!$emailLoggato) {
    die("Accesso non autorizzato.");
}

if (!$nomeProgetto) {
    die("Nome progetto mancante.");
}

try {
    $pdo = getPDO();

    // Verifico che il progetto esista e che l'utente sia il creator
    $res = $pdo->prepare("SELECT emailCreator FROM progetto WHERE nome = :nomeProgetto LIMIT 1");
    $res->bindValue(':nomeProgetto', $nomeProgetto);
    $res->execute();
    $progetto = $res->fetch(PDO::FETCH_ASSOC);
    $res->closeCursor();

    if ($progetto['emailCreator'] !== $emailLoggato) {
        die("Non hai i permessi per cancellare questo progetto.");
    }

    // Cancello il progetto
    $res = $pdo->prepare("DELETE FROM progetto WHERE nome = :nomeProgetto");
    $res->bindValue(':nomeProgetto', $nomeProgetto);
    $res->execute();
    $res->closeCursor();

    // Reindirizzo alla homepage o pagina di successo
    header("Location: ../projects.php");
    exit;

} catch (PDOException $e) {
    die("Errore nella cancellazione del progetto: " . $e->getMessage());
}
