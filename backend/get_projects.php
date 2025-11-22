<?php
require_once 'pdo.php';

function getProgetti(PDO $pdo): array
{
    $res = $pdo->query("CALL GetAllProjects()");
    $progetti = $res->fetchAll(PDO::FETCH_ASSOC);
    $res->closeCursor();
    while ($res->nextRowset()) {
    }
    return $progetti;
}

function getUltimoProgetto(PDO $pdo): ?array
{
    $res = $pdo->query("CALL GetLastProject()");
    $progetto = $res->fetch(PDO::FETCH_ASSOC);
    $res->closeCursor();
    while ($res->nextRowset()) {
    }
    return $progetto ?: null;
}

function getProgettoInScadenza(PDO $pdo): ?array
{
    $res = $pdo->query("CALL GetExpiringProject()");
    $progetto = $res->fetch(PDO::FETCH_ASSOC);
    $res->closeCursor();
    while ($res->nextRowset()) {
    }
    return $progetto ?: null;
}

function isHardware(string $nomeProgetto): bool
{
    $pdo = getPDO();

    $res = $pdo->prepare("CALL CheckHardware(:progetto)");
    $res->bindValue(':progetto', $nomeProgetto);
    $res->execute();

    $result = $res->fetch(PDO::FETCH_ASSOC);
    $res->closeCursor();

    return !empty($result) && $result['isHardware'] === 1;
}

function isOpen(string $nomeProgetto): bool
{
    $pdo = getPDO();
    $res = $pdo->prepare("SELECT stato FROM progetto WHERE nome = :nome");
    $res->bindValue(':nome', $nomeProgetto);
    $res->execute();
    $stato = $res->fetchColumn();

    return $stato === 'aperto';
}

