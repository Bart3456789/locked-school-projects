<?php
session_start();
require_once 'assets/db.php';

// haal de ingelogde gebruiker op uit de database op basis van sessie ID
$sql = $db->prepare("SELECT * FROM users WHERE id = ?");
$sql->execute([$_SESSION['user_id']]);
$gebruiker = $sql->fetch(PDO::FETCH_ASSOC);

// haal alle posts op van de ingelogde gebruiker, nieuwste eerst
$sql3 = $db->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC");
$sql3->execute([$_SESSION['user_id']]);
$mijnPosts = $sql3->fetchAll(PDO::FETCH_ASSOC);

// als het formulier verstuurd is, sla de nieuwe gegevens op
if ($_SERVER['REQUEST_METHOD'] == 'POST'){

    // haal alle ingevulde velden op uit het formulier
    $naam      = $_POST['naam'];
    $email     = $_POST['email'];
    $headline  = $_POST['headline'];
    $about     = $_POST['about'];
    $skills    = $_POST['skills'];
    $interests = $_POST['interests'];
    $avatar    = $_POST['avatar'];

    // UPDATE: pas de bestaande rij aan in de database
    // WHERE id=? zorgt dat alleen jouw profiel wordt aangepast
    $sql = $db->prepare("UPDATE users SET name=?, email=?, headline=?, about=?, skills=?, interests=?, avatar=? WHERE id=?");
    $sql->execute([$naam, $email, $headline, $about, $skills, $interests, $avatar, $_SESSION['user_id']]);

    // stuur terug naar je profielpagina na opslaan
    header('Location: user.php?id=' . $_SESSION['user_id']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Profiel bewerken - Mon-In</title>
    <!-- Bootstrap: zorgt voor mooie styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- ============ NAVBAR ============ -->
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <!-- logo links, klikt terug naar homepagina -->
            <a class="navbar-brand fw-bold" href="index.php">Mon-IN</a>
            <div>
                <a href="index.php" class="btn btn-outline-light btn-sm me-2">Home</a>
                <!-- als je ingelogd bent: toon profiel en uitloggen -->
                <!-- anders: toon login en registreren -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="user.php?id=<?= $_SESSION['user_id'] ?>" class="btn btn-outline-light btn-sm me-2">Profiel</a>
                    <a href="logout.php" class="btn btn-light btn-sm">Uitloggen</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-light btn-sm">Login</a>
                    <a href="register.php" class="btn btn-light btn-sm">Registreren</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <h2 class="mb-4">Edit Profile</h2>

                <!-- ============ BEWERK FORMULIER ============ -->
                <!-- value= vult elk veld vooraf in met de huidige gegevens -->
                <form method="POST" action="edit-user.php">
                    <div class="mb-3">
                        <label>Naam</label>
                        <!-- htmlspecialchars() beschermt tegen XSS aanvallen -->
                        <input type="text" name="naam" class="form-control" value="<?= htmlspecialchars($gebruiker['name']) ?>">
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($gebruiker['email']) ?>">
                    </div>
                    <div class="mb-3">
                        <label>Headline</label>
                        <input type="text" name="headline" class="form-control" value="<?= htmlspecialchars($gebruiker['headline']) ?>">
                    </div>
                    <div class="mb-3">
                        <label>Over mij</label>
                        <!-- textarea heeft geen value= maar de tekst ertussen -->
                        <textarea name="about" class="form-control" rows="4"><?= htmlspecialchars($gebruiker['about']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Skills</label>
                        <input type="text" name="skills" class="form-control" value="<?= htmlspecialchars($gebruiker['skills']) ?>">
                    </div>
                    <div class="mb-3">
                        <label>Interesses</label>
                        <input type="text" name="interests" class="form-control" value="<?= htmlspecialchars($gebruiker['interests']) ?>">
                    </div>
                    <div class="mb-3">
                        <label>Profielfoto URL</label>
                        <input type="text" name="avatar" class="form-control" value="<?= htmlspecialchars($gebruiker['avatar']) ?>">
                    </div>
                    <!-- knop om het formulier te versturen -->
                    <button type="submit" class="btn btn-primary w-100">Opslaan</button>
                </form>

                <!-- ============ MIJN POSTS ============ -->
                <h4 class="mt-4">Mijn Posts</h4>
                <!-- loop door alle posts van de ingelogde gebruiker -->
                <?php foreach ($mijnPosts as $post): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <!-- tekst van de post -->
                            <p><?= htmlspecialchars($post['content']) ?></p>
                            <!-- datum en tijd van de post -->
                            <small class="text-muted">
                                <?= date('d-m-Y H:i', strtotime($post['created_at'])) ?>
                            </small>
                            <!-- verwijder knop — stuurt post ID mee naar delete-post.php -->
                            <a href="delete-post.php?id=<?= $post['id'] ?>" class="btn btn-danger btn-sm float-end">delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </div>

</body>
</html>