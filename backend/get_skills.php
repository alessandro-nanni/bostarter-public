<?php
require_once 'pdo.php';

function getCompetenze(): array {
    $pdo = getPDO();
    $res = $pdo->prepare("CALL GetCompetence()");
    $res->execute();
    $competenze = $res->fetchAll(PDO::FETCH_ASSOC);
    $res->closeCursor();
    return $competenze;
}

function getProfiliProgetto(string $nomeProgetto): array {
    $pdo = getPDO();
    $res = $pdo->prepare("CALL GetProjectProfiles(:nomeProgetto)");
    $res->bindValue(':nomeProgetto', $nomeProgetto);
    $res->execute();
    $profili = $res->fetchAll(PDO::FETCH_ASSOC);
    $res->closeCursor();

    // per ciascun profilo carico le skill
    foreach ($profili as &$profilo) {
        $res2 = $pdo->prepare("CALL GetProfileSkills(:idProfilo)");
        $res2->bindValue(':idProfilo', $profilo['id'], PDO::PARAM_INT);
        $res2->execute();
        $profilo['skills'] = $res2->fetchAll(PDO::FETCH_ASSOC);
        $res2->closeCursor();
    }

    return $profili;
}

function getSkillUtente(string $email): array {
    $pdo = getPDO();
    $res = $pdo->prepare("CALL GetUserSkills(:emailUtente)");
    $res->bindValue(':emailUtente', $email);
    $res->execute();
    $skills = $res->fetchAll(PDO::FETCH_ASSOC);
    $res->closeCursor();

    return $skills;
}

function getSkillUtenteMap(string $email): array {
    // mappa competenza - livello
    $map = [];
    foreach (getSkillUtente($email) as $us) {
        $map[$us['competenza']] = $us['livello'];
    }

    return $map;
}

function getCandidatureUtente(string $email, string $nomeProgetto): array {
    $pdo = getPDO();
    $res = $pdo->prepare("CALL GetUserApplications(:emailUtente, :nomeProgetto)");
    $res->bindValue(':emailUtente', $email);
    $res->bindValue(':nomeProgetto', $nomeProgetto);
    $res->execute();
    $applications = $res->fetchAll(PDO::FETCH_ASSOC);
    $res->closeCursor();

    // mappa idProfilo - true
    $map = [];
    foreach ($applications as $cand) {
        $map[$cand['idProfilo']] = true;
    }

    return $map;
}
