<?php
// Singleton PDO
function getPDO()
{
    static $pdo = null;
    if ($pdo === null) {
        $servername = "bostarter.mysql.database.azure.com";
        $username = "alnan";
        $password = "B0starter!";
        $dbname = "bostarter";

        try {
            $pdo = new PDO(
                "mysql:host=$servername;dbname=$dbname;port=3306;charset=utf8mb4;sslmode=require",
                $username,
                $password,
                [
                    PDO::MYSQL_ATTR_SSL_CA => __DIR__ . '/BaltimoreCyberTrustRoot.crt.pem',
                    PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->exec('SET NAMES "utf8mb4"');

        } catch (PDOException $e) {
            echo "Connessione non riuscita: " . $e->getMessage();
            exit();
        }
    }
    return $pdo;
}
