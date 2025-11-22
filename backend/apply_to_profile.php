<?php
session_start();
require_once 'pdo.php';
require_once 'dbmongo.php';


$emailLoggato = $_SESSION['email'] ?? null;
if (!$emailLoggato) {
    header("Location: ../login.php");
    exit;
}
try {
    $pdo = getPDO();
// controllo idProfilo inviato
    $idProfilo = $_POST['idProfilo'] ?? null;
    if (!$idProfilo) {
        die("Errore: profilo non specificato.");
    }


// controllo se l'utente ha già fatto domanda per questo profilo
    $resControllo = $pdo->prepare("
        SELECT 1 
        FROM candidatura 
        WHERE emailUtente = :email AND idProfilo = :idProfilo
    ");
    $resControllo->bindValue(':email', $emailLoggato);
    $resControllo->bindValue(':idProfilo', $idProfilo, PDO::PARAM_INT);
    $resControllo->execute();
    $esiste = $resControllo->fetchColumn();
    $resControllo->closeCursor();

    if ($esiste) {
        die("Hai già fatto domanda per questo profilo.");
    }

    $resInserimento = $pdo->prepare("
        INSERT INTO candidatura (emailUtente, idProfilo) 
        VALUES (:email, :idProfilo)
    ");
    $resInserimento->bindValue(':email', $emailLoggato);
    $resInserimento->bindValue(':idProfilo', $idProfilo, PDO::PARAM_INT);
    $resInserimento->execute();

    logAction($emailLoggato, 'apply profile', ['idProfilo' => $idProfilo]);

    header("Location: ../details.php?progetto=" . urlencode($_GET['progetto'] ?? ''));
    exit();
} catch (PDOException $e) {
    die("Errore durante la candidatura: " . $e->getMessage());
}