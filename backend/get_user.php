<?php
require_once 'pdo.php';

function getDatiUser(PDO $pdo, string $email): ?array
{
    $res = $pdo->prepare("CALL GetUserFullInfo(:email)");
    $res->bindValue(':email', $email);
    $res->execute();

    $user = $res->fetch(PDO::FETCH_ASSOC);
    $res->closeCursor();

    return $user ?: null;
}

function isCreator(): bool
{
    if (!isset($_SESSION['email'])) {
        return false;
    }

    try {
        $pdo = getPDO();
        $res = $pdo->prepare("CALL IsCreator(:email)");
        $res->bindValue(':email', $_SESSION['email']);
        $res->execute();

        // se è presente un valore, allora vuol dire che c'è un admin
        return $res->fetchColumn() !== false;
    } catch (PDOException $e) {
        return false;
    }
}

function isAdmin(): bool
{
    if (!isset($_SESSION['email'])) {
        return false;
    }

    try {
        $pdo = getPDO();
        $res = $pdo->prepare("CALL IsAdmin(:email)");
        $res->bindValue(':email', $_SESSION['email']);
        $res->execute();

        // se è presente un valore, allora vuol dire che c'è un admin
        return $res->fetchColumn() !== false;
    } catch (PDOException $e) {
        return false;
    }
}