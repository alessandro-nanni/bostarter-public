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

    $res = $pdo->prepare("CALL GetCompetence()");
    $res->execute();
    $competenze = $res->fetchAll(PDO::FETCH_ASSOC);

    $nome = $_POST['nome'] ?? '';

    if (!empty($nome)) {
        $res = $pdo->prepare("CALL AddCompetence(:nome, :emailAdmin)");
        $res->bindValue(':nome', $nome);
        $res->bindValue(':emailAdmin', $emailLoggato);
        $res->execute();

        logAction($emailLoggato, 'add competence', ['competence' => $nome]);

    }

    header("Location: ../add_competence.php");
    exit;
} catch (PDOException $e) {
    die("Errore nell'aggiunta della competenza: " . $e->getMessage());
}