<?php
include 'pdo.php';
require_once 'dbmongo.php';


$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$nickname = $_POST['nickname'] ?? '';
$nome = $_POST['nome'] ?? '';
$cognome = $_POST['cognome'] ?? '';
$annoN = $_POST['annoN'] ?? '';
$luogo = $_POST['luogo'] ?? '';
$tipo = $_POST['tipo'] ?? '';
$codice = $_POST['adminCode'] ?? null; // solo se admin

try {
    $pdo = getPDO();

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "CALL RegisterUser(:email, :password, :nickname, :nome, :cognome, :annoN, :luogo)";
    $res = $pdo->prepare($sql);

    $res->bindValue(":email", $email);
    $res->bindValue(":password", $hashedPassword);
    $res->bindValue(":nickname", $nickname);
    $res->bindValue(":nome", $nome);
    $res->bindValue(":cognome", $cognome);
    $res->bindValue(":annoN", $annoN, PDO::PARAM_INT);
    $res->bindValue(":luogo", $luogo);

    $res->execute();

// controllo creator e admin
    if ($tipo === "admin") {
        if ($codice === null) {
            die("Codice mancante per admin");
        }
        $res = $pdo->prepare("CALL RegisterAdmin(:email, :codice)");
        $res->bindValue(":email", $email);
        $res->bindValue(":codice", $codice, PDO::PARAM_INT);
        $res->execute();
    } elseif ($tipo === "creator") {
        $res = $pdo->prepare("CALL RegisterCreator(:email)");
        $res->bindValue(":email", $email);
        $res->execute();
    }

    logAction($email, 'register', ['email' => $email]);
// redirect al login
    header("Location: ../login.php");
    exit();

} catch (PDOException $e) {
    die("Errore registrazione: " . $e->getMessage());
}
