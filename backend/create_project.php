<?php
session_start();
include 'pdo.php';
require_once 'dbmongo.php';

if (!isset($_SESSION['email'])) {
    die("Errore: utente non loggato.");
}
$emailCreator = $_SESSION['email'];

$nome = $_POST['nome'] ?? '';
$desc = $_POST['desc'] ?? '';
$dataLimite = $_POST['dataLimite'] ?? '';
$budget = $_POST['budget'] ?? 0;
$tipo = $_POST['tipo'] ?? '';

try {
    $pdo = getPDO();

    $res = $pdo->prepare("CALL RegisterProject(:nome, :dataLimite, :descrizione, :budget, :emailCreator, :tipo)");
    $res->bindValue(':nome', $nome);
    $res->bindValue(':dataLimite', $dataLimite);
    $res->bindValue(':descrizione', $desc);
    $res->bindValue(':budget', $budget);
    $res->bindValue(':emailCreator', $emailCreator);
    $res->bindValue(':tipo', $tipo);
    $res->execute();

    logAction($emailCreator, 'create project', ['nome' => $nome]);


    if (!empty($_FILES['photos']) && is_array($_FILES['photos']['name'])) {
        foreach ($_FILES['photos']['tmp_name'] as $key => $nomeTemp) {
            if ($_FILES['photos']['error'][$key] === UPLOAD_ERR_OK) {
                $imgData = file_get_contents($nomeTemp);

                $resFoto = $pdo->prepare("CALL RegisterPhoto(:nomeProgetto, :url)");
                $resFoto->bindParam(':url', $imgData, PDO::PARAM_LOB);
                $resFoto->bindValue(':nomeProgetto', $nome);
                $resFoto->execute();

                logAction($emailCreator, 'insert photo');

            }
        }
    }

    // Redirect dopo successo
    header("Location: ../create_reward.php?progetto=" . urlencode($nome));
    exit();

} catch (PDOException $e) {
    die("Errore durante la creazione del progetto: " . $e->getMessage());
}

