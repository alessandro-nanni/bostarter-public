<?php
require_once 'pdo.php';

function getRewardProgetto(PDO $pdo, string $nomeProgetto): array
{
    if (!$nomeProgetto) {
        throw new InvalidArgumentException("Nome progetto non specificato.");
    }


    $res = $pdo->prepare("CALL GetRewardsByProject(:nomeProgetto)");
    $res->bindValue(':nomeProgetto', $nomeProgetto);
    $res->execute();
    $rewards = $res->fetchAll(PDO::FETCH_ASSOC);
    $res->closeCursor();

    foreach ($rewards as &$r) {
        if (!empty($r['url'])) {
            $r['url'] = base64_encode($r['url']);
        }
    }

    return $rewards;
}

function getRewardUtente(PDO $pdo, string $email): array
{
    if (!$email) {
        throw new InvalidArgumentException("Email utente non specificata.");
    }

    $res = $pdo->prepare("CALL GetUserRewards(:email)");
    $res->bindValue(':email', $email);
    $res->execute();

    $rewards = $res->fetchAll(PDO::FETCH_ASSOC);
    $res->closeCursor();

    foreach ($rewards as &$r) {
        if (!empty($r['url'])) {
            $r['url'] = base64_encode($r['url']);
        }
    }

    return $rewards;
}

function getCommenti(PDO $pdo, string $nomeProgetto): array
{

    $res = $pdo->prepare("CALL GetComments(:progetto)");
    $res->bindValue(':progetto', $nomeProgetto);
    $res->execute();

    $commenti = [];
    do {
        $risposta = $res->fetchAll(PDO::FETCH_ASSOC);
        if ($risposta) {
            $commenti = $risposta;
        }
    } while ($res->nextRowset());

    $res->closeCursor();

    return $commenti;
}

function getFinanziamentiProgetto(PDO $pdo, string $nomeProgetto): ?float
{
    $res = $pdo->prepare("CALL GetProjectFinancing(:nome)");
    $res->bindValue(':nome', $nomeProgetto);
    $res->execute();

    $totale = $res->fetchColumn();
    $res->closeCursor();
    return $totale !== false ? (float)$totale : 0.0;
}

function getFotoProgetto(PDO $pdo, string $nomeProgetto): array
{
    $res = $pdo->prepare("CALL GetAllPhotosByProject(:nome)");
    $res->bindValue(':nome', $nomeProgetto);
    $res->execute();

    $photos = [];
    while ($row = $res->fetch(PDO::FETCH_ASSOC)) {
        if (!empty($row['url'])) {
            $photos[] = 'data:image/*;base64,' . base64_encode($row['url']);
        }
    }

    $res->closeCursor();
    return $photos;
}

function getPrimaFotoProgetto(PDO $pdo, string $nomeProgetto): ?string
{
    $res = $pdo->prepare("CALL GetFirstPhotoByProject(:nome)");
    $res->bindValue(':nome', $nomeProgetto);
    $res->execute();

    $url = $res->fetchColumn();
    $res->closeCursor();

    return $url ? 'data:image/*;base64,' . base64_encode($url) : null;
}

function getDettagliProgetto(string $nomeProgetto): array
{
    $pdo = getPDO();
    $proj = null;
    $photos = [];
    $finanziamenti = [];

    if ($nomeProgetto) {
        $res = $pdo->prepare("CALL GetProjectByName(:nome)");
        $res->bindValue(':nome', $nomeProgetto);
        $res->execute();
        $proj = $res->fetch(PDO::FETCH_ASSOC);
        $res->closeCursor();

        if ($proj) {
            $photos = getFotoProgetto($pdo, $nomeProgetto);

            $res = $pdo->prepare("CALL GetFinancingByProject(:nome)");
            $res->bindValue(':nome', $nomeProgetto);
            $res->execute();
            $finanziamenti = $res->fetchAll(PDO::FETCH_ASSOC);
            $res->closeCursor();
        }
    }

    return [
        'pdo' => $pdo,
        'proj' => $proj,
        'photos' => $photos,
        'finanziamenti' => $finanziamenti
    ];
}

function getComponentiProgetto(string $nomeProgetto): array
{
    $pdo = getPDO();
    $res = $pdo->prepare("CALL GetComponents(:progetto)");
    $res->bindValue(':progetto', $nomeProgetto);
    $res->execute();
    $componenti = $res->fetchAll(PDO::FETCH_ASSOC);
    $res->closeCursor();
    return $componenti;
}
