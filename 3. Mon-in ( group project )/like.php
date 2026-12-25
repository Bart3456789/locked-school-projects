<?php
session_start();
require_once 'assets/db.php';
// haal het post ID op uit de URL
$post_id = $_GET['id'];
// gebruik de sessie ID om bij te houden wie er geliket heeft
$session_id = session_id();
// controleer of deze persoon deze post al geliket heeft
$sql = $db->prepare("SELECT * FROM likes WHERE session_id = ? AND post_id = ?");
$sql->execute([$session_id, $post_id]);
$like = $sql->fetch(PDO::FETCH_ASSOC);
// als al geliket, verwijder de like
if ($like) {
    $sql2 = $db->prepare("DELETE FROM likes WHERE session_id = ? AND post_id = ?");
    $sql2->execute([$session_id, $post_id]);
} else {
    // nog niet geliket, voeg like toe
    $sql2 = $db->prepare("INSERT INTO likes (session_id, post_id) VALUES (?, ?)");
    $sql2->execute([$session_id, $post_id]);
}
// stuur terug naar de vorige pagina
header('Location: index.php');
exit;