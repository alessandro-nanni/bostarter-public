<?php
require_once 'pdo.php';

function getTop3Creator(PDO $pdo): array
{
    try {
        $res = $pdo->query("SELECT * FROM Top3Creator");
        $topCreator = $res->fetchAll(PDO::FETCH_ASSOC);
        $res->closeCursor();

        return $topCreator;

    } catch (PDOException $e) {
        throw new RuntimeException("Errore durante il recupero della statistica: " . $e->getMessage());
    }
}

function getTop3Progetti(PDO $pdo): array
{
    try {
        $res = $pdo->query("SELECT * FROM Top3Projects");
        $topProgetti = $res->fetchAll(PDO::FETCH_ASSOC);
        $res->closeCursor();

        return $topProgetti;

    } catch (PDOException $e) {
        throw new RuntimeException("Errore durante il recupero della statistica: " . $e->getMessage());
    }
}

function getTop3Finanziatori(PDO $pdo): array
{
    try {
        $res = $pdo->query("SELECT * FROM Top3Financiers");
        $topFinanziatori = $res->fetchAll(PDO::FETCH_ASSOC);
        $res->closeCursor();

        return $topFinanziatori;

    } catch (PDOException $e) {
        throw new RuntimeException("Errore durante il recupero della statistica: " . $e->getMessage());
    }
}