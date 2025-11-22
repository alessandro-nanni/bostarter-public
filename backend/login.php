<?php
include 'pdo.php';


$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$tipo = $_POST['tipo'] ?? '';
$codice = $_POST['adminCode'] ?? null; // solo se admin

try {
    $pdo = getPDO();

    $res = $pdo->prepare("CALL GetUserByEmail(:email, :tipo, :codice)");
    $res->bindValue(":email", $email);
    $res->bindValue(":tipo", $tipo);
    $res->bindValue(":codice", $codice, PDO::PARAM_INT);
    $res->execute();

    $user = $res->fetch(PDO::FETCH_ASSOC);
    $res->closeCursor();


    if (!$user) {
        echo "Utente non trovato";
        exit();
    }

    if (password_verify($password, $user['password'])) {
        session_start();
        $_SESSION['email'] = $email;
        $_SESSION['nickname'] = $user['nickname'];
        $_SESSION['nome'] = $user['nome'];
        $_SESSION['cognome'] = $user['cognome'];

        // riporto all'indice
        header("Location: ../index.php");
        exit();
    } else {
        echo "Email o password non corretti.";
    }
} catch (PDOException $e) {
    die("Errore login: " . $e->getMessage());
}