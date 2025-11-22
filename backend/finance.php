<?php
require_once 'get_user.php';
require_once 'dbmongo.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$emailLoggato = $_SESSION['email'] ?? null;
if (!$emailLoggato) {
    die("Devi essere loggato per finanziare un progetto.");
}

$nomeProgetto = $_POST['nomeProgetto'] ?? null;
$importo = $_POST['importo'] ?? 0;
$codiceReward = $_POST['reward'] ?? null;

if (!$nomeProgetto || $importo <= 0) {
    die("Importo non valido o progetto mancante.");
}

try {
    $pdo = getPDO();

    if ($codiceReward) {
        $res = $pdo->prepare("CALL RegisterFinancing(:email, :progetto, :importo, :reward)");
        $res->bindValue(':email', $emailLoggato);
        $res->bindValue(':progetto', $nomeProgetto);
        $res->bindValue(':importo', $importo);
        $res->bindValue(':reward', $codiceReward);
    } else {
        $res = $pdo->prepare("CALL RegisterFinancing(:email, :progetto, :importo, NULL)");
        $res->bindValue(':email', $emailLoggato);
        $res->bindValue(':progetto', $nomeProgetto);
        $res->bindValue(':importo', $importo);
    }
    $res->execute();

    logAction($emailLoggato, 'finance project', ['nome progetto' => $nomeProgetto, 'quantita' => $importo, 'reward' => $codiceReward]);

    $res->closeCursor();

    header("Location: ../projects.php");
    exit();

} catch (PDOException $e) {
    die("Errore nella creazione del finanziamento: " . $e->getMessage());
}

