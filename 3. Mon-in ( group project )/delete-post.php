<?php
session_start();
require_once 'assets/db.php';
// haal het id van de post van de url
$id = $_GET['id'];
// controleren of de post van de persoon is
$sql = $db->prepare("SELECT * FROM posts WHERE id = ? AND user_id = ?");
$sql->execute([$id, $_SESSION['user_id']]);
$post = $sql->fetch(PDO::FETCH_ASSOC);
// als de post fan ingelogde user is verwijder het
if ($post){
    // eerst de likes van deze post verwijderen
    // anders weigert de database omdat likes gekoppeld zijn aan de post
    $sql2 = $db->prepare("DELETE FROM likes WHERE post_id = ?");
    $sql2->execute([$id]);

    // daarna pas de post zelf verwijderen
    $sql3 = $db->prepare("DELETE FROM posts WHERE id = ?");
    $sql3->execute([$id]);
}
// stuur door naar edit pagina
header('Location: edit-user.php');
exit;