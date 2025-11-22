<?php
require_once 'pdo.php';

function getCandidaturaCreator(PDO $pdo, string $emailCreator): array
{
    try {
        $res = $pdo->prepare("CALL GetCandidatureByCreator(:emailCreator)");
        $res->bindValue(':emailCreator', $emailCreator);
        $res->execute();

        $candidature = $res->fetchAll(PDO::FETCH_ASSOC);

        $res->closeCursor();
        return $candidature ?: [];
    } catch (PDOException $e) {
        return [];
    }
}

function accettaCandidatura(PDO $pdo, string $emailUtente, int $idProfilo, string $nomeProgetto): bool
{
    try {
        $res = $pdo->prepare("CALL AcceptCandidature(:emailUtente, :idProfilo, :nomeProgetto)");
        $res->bindValue(':emailUtente', $emailUtente);
        $res->bindValue(':idProfilo', $idProfilo, PDO::PARAM_INT);
        $res->bindValue(':nomeProgetto', $nomeProgetto);
        $res->execute();

        $res->closeCursor();
        return true;
    } catch (PDOException $e) {
        return false;
    }
}
