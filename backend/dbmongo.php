<?php
require '../vendor/autoload.php'; // Composer autoload
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/..");
$dotenv->load();


function getMongoDB() {
    static $db = null;

    if ($db === null) {
        $uri = $_ENV['MONGO_URI'];
        $client = new MongoDB\Client($uri);
        $db = $client->selectDatabase($_ENV['MONGO_DB']);
    }

    return $db;
}

// Funzione per loggare azioni
function logAction($userId, $action, $details = [], $ip = null, $userAgent = null) {
    $db = getMongoDB();
    $logs = $db->logs;

    $logs->insertOne([
        'userId' => $userId,
        'action' => $action,
        'details' => $details,
        'timestamp' => new MongoDB\BSON\UTCDateTime(),
    ]);
}

