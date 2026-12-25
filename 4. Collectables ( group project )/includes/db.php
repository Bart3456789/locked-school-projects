<?php
// verbinding maken met de database
$host = 'localhost';
$dbname = 'collectables';
$username = 'root';
$password = '';

// php data object gebruiken om verbinding te maken met de database
// try catch gebruiken om eventuele fouten af te handelen
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
// zorgd dat pdo fouten gooit als exeptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//  Dit zorgt dat resultaten als arrays komen
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e){
// als het verbinden mis lukt  stopt ales end laat de vout zien
    die("Database verbinding mislukt: " . $e->getMessage());
}