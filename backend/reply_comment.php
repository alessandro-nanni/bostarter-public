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

    $idCommento = $_POST['commentId'] ?? null;
    $testoRisposta = trim($_POST['risposta'] ?? '');

    if (!empty($idCommento) && !empty($testoRisposta)) {
        try {
            $res = $pdo->prepare("CALL ReplyComment(:id, :risposta)");
            $res->bindValue(':id', $idCommento, PDO::PARAM_INT);
            $res->bindValue(':risposta', $testoRisposta);
            $res->execute();

            while ($res->nextRowset()) {
            }

            $res->closeCursor();
        } catch (Exception $e) {
            error_log("Errore ReplyComment: " . $e->getMessage());
        }
    }

    $nomeProgetto = $_POST['progetto'] ?? '';
    header("Location: ../details.php?progetto=" . urlencode($nomeProgetto));
    exit;

} catch (PDOException $e) {
    die("Errore inserimento risposta: " . $e->getMessage());
}

