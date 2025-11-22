<?php
session_start();
include 'pdo.php';
require_once 'dbmongo.php';

if (!isset($_SESSION['email'])) {
    die("Errore: utente non loggato.");
}

$emailCreator = $_SESSION['email'];
$nomeProgetto = $_POST['nomeProgetto'] ?? '';
$descReward = $_POST['descReward'] ?? '';
$imgData = null;

if (isset($_FILES['photoReward']) && $_FILES['photoReward']['error'] === UPLOAD_ERR_OK) {
    $imgData = file_get_contents($_FILES['photoReward']['tmp_name']);
} else {
    die("Errore: file reward non caricato correttamente.");
}

try {
    $pdo = getPDO();

    $res = $pdo->prepare("CALL CreateReward(:descrizione, :url, :nomeProgetto)");
    $res->bindParam(':descrizione', $descReward);
    $res->bindParam(':url', $imgData, PDO::PARAM_LOB);
    $res->bindParam(':nomeProgetto', $nomeProgetto);
    $res->execute();

    logAction($emailCreator, 'create reward', [
        'progetto' => $nomeProgetto,
        'descrizione' => $descReward
    ]);

    header("Location: ../create_reward.php?progetto=" . urlencode($nomeProgetto));
    exit();

} catch (PDOException $e) {
    echo "Errore durante la creazione della reward: " . $e->getMessage();
}
