<?php
session_start();
require_once 'assets/db.php';
// controleer of de gebruiker ingelogd is
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
// haal de tekst op uit het formulier
$content = $_POST['content'];
// controleer of het veld niet leeg is
if (empty(trim($content))) {
    header('Location: index.php');
    exit;
}
// sla de post op in de database
$sql = $db->prepare("INSERT INTO posts (content, user_id) VALUES (?, ?)");
$sql->execute([$content, $_SESSION['user_id']]);
// stuur terug naar de homepagina
header('Location: index.php');
exit;