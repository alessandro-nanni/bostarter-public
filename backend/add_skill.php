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

    $competenza = $_POST['competenza'] ?? '';
    $livello = $_POST['livello'] ?? -1;

    if ($competenza && $livello >= 0 && $livello <= 5) {

        $res = $pdo->prepare("CALL AddSkill(:competenza, :email, :livello)");
        $res->bindValue(':competenza', $competenza);
        $res->bindValue(':email', $emailLoggato);
        $res->bindValue(':livello', $livello, PDO::PARAM_INT);
        $res->execute();
        $res->closeCursor();

        logAction($emailLoggato, 'add skill', [
            'competenza' => $competenza,
            'livello' => $livello
        ]);
    }
    header("Location: ../add_skill.php");
    exit;
} catch (PDOException $e) {
    die("Errore nell'aggiunta della skill: " . $e->getMessage());
}