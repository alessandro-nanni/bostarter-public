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


$nomeProgetto = $_GET['progetto'] ?? '';
if (!$nomeProgetto) {
    die("Errore: progetto non specificato.");
}

try {
    $pdo = getPDO();

    $nomeComp = trim($_POST['nomeComp'] ?? '');
    $prezzo = $_POST['prezzo'] ?? 0;
    $quantita = $_POST['quantita'] ?? 1;
    $descrizione = trim($_POST['descrizione'] ?? '');

    if (!empty($nomeComp) && $quantita > 0) {

        $res = $pdo->prepare("CALL AddComponent(:nomeComp, :prezzo, :descrizione, :quantita, :progetto)");
        $res->bindValue(':nomeComp', $nomeComp);
        $res->bindValue(':prezzo', $prezzo);
        $res->bindValue(':descrizione', $descrizione);
        $res->bindValue(':quantita', $quantita);
        $res->bindValue(':progetto', $nomeProgetto);
        $res->execute();

        logAction($emailLoggato, 'add component', ['component' => $nomeComp]);

        $res->closeCursor();

    }

    header("Location: ../add_component.php?progetto=" . urlencode($nomeProgetto));
    exit;

} catch (PDOException $e) {
    die("Errore nell'aggiunta della componente: " . $e->getMessage());
}