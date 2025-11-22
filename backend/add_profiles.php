<?php
require_once 'pdo.php';
require_once 'dbmongo.php';

$pdo = getPDO();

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


$nomeProfilo = $_POST['nomeProfilo'] ?? null;
$competenze = $_POST['competenze'] ?? [];
$livelli = $_POST['livelli'] ?? [];

if (!$nomeProfilo || empty($competenze) || empty($livelli)) {
    die("Errore: dati mancanti.");
}

try {
    // dato che stiamo cercando di inserire dati in più tabelle
    // ci è risultato opportuno usare una transaction
    $pdo->beginTransaction();

    // inserimento nuovo profilo
    $res = $pdo->prepare("INSERT INTO profilo (nome) VALUES (:nomeProfilo)");
    $res->bindValue(':nomeProfilo', $nomeProfilo);
    $res->execute();
    $idProfilo = $pdo->lastInsertId();

    // associo profilo al progetto
    $resAssociaProfili = $pdo->prepare("
            INSERT INTO profiliRichiesti (nomeProgettoSoftware, idProfilo) 
            VALUES (:nomeProgetto, :idProfilo)
        ");
    $resAssociaProfili->bindValue(':nomeProgetto', $nomeProgetto);
    $resAssociaProfili->bindValue(':idProfilo', $idProfilo, PDO::PARAM_INT);
    $resAssociaProfili->execute();

    foreach ($competenze as $index => $compNome) {
        $livello = $livelli[$index] ?? 0;

        $resGetSkill = $pdo->prepare("CALL GetSkillId(:compNome, :livello)");
        $resGetSkill->bindValue(':compNome', $compNome);
        $resGetSkill->bindValue(':livello', $livello, PDO::PARAM_INT);
        $resGetSkill->execute();
        $skill = $resGetSkill->fetch(PDO::FETCH_ASSOC);
        $resGetSkill->closeCursor();

        if (!$skill) {
            $resInserisciSkill = $pdo->prepare("
                    INSERT INTO skill (nomeCompetenza, livello) 
                    VALUES (:compNome, :livello)
                ");
            $resInserisciSkill->bindValue(':compNome', $compNome);
            $resInserisciSkill->bindValue(':livello', $livello, PDO::PARAM_INT);
            $resInserisciSkill->execute();
            $idSkill = $pdo->lastInsertId();
        } else {
            $idSkill = $skill['id'];
        }

        $resAssociaSkill = $pdo->prepare("
                INSERT INTO skillDomandate (idProfilo, idSkill) 
                VALUES (:idProfilo, :idSkill)
            ");
        $resAssociaSkill->bindValue(':idProfilo', $idProfilo, PDO::PARAM_INT);
        $resAssociaSkill->bindValue(':idSkill', $idSkill, PDO::PARAM_INT);
        $resAssociaSkill->execute();
    }

    logAction($emailLoggato, 'add profile', ['profile' => $nomeProfilo]);

    $pdo->commit();

    // redirect alla stessa pagina per poter inserire altri profili
    header("Location: ../add_profiles.php?progetto=" . urlencode($nomeProgetto));
    exit();

} catch (Exception $e) {
    $pdo->rollBack();
    die("Errore durante il salvataggio del profilo: " . $e->getMessage());
}
