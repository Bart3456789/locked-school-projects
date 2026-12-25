<?php
session_start();
require_once 'assets/db.php';

// haal het gebruiker ID op uit de URL 
$id = $_GET['id'];

// haal de gegevens van die gebruiker op uit de database
$sql = $db->prepare("SELECT * FROM users WHERE id = ?");
$sql->execute([$id]);
$gebruiker = $sql->fetch(PDO::FETCH_ASSOC);

// haal alle posts op van deze gebruiker, nieuwste eerst
$sql2 = $db->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC");
$sql2->execute([$id]);
$posts = $sql2->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <!-- naam van de gebruiker in de browsertab -->
    <title><?= htmlspecialchars($gebruiker['name']) ?> - Mon-In</title>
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

    <div class="container">
        <div class="col-lg-7">

            <!-- ============ PROFIELKAART ============ -->
            <div class="card mb-4">
                <div class="card-body">

                    <!-- foto, naam & headline naast elkaar -->
                    <div class="d-flex align-items-center mb-3">
                        <!-- profielfoto als ronde afbeelding -->
                        <img src="<?= $gebruiker['avatar'] ?>" class="rounded-circle me-3" style="width: 80px; height: 80px; object-fit: cover;">
                        <div>
                            <h3><?= htmlspecialchars($gebruiker['name']) ?></h3>
                            <!-- edit knop alleen zichtbaar voor de eigenaar van het profiel -->
                            <!-- vergelijkt het ingelogde user_id met het profiel id -->
                            <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $gebruiker['id']): ?>
                                <a href="edit-user.php" class="btn btn-outline-primary btn-sm mt-2">Edit</a>
                            <?php endif; ?>
                            <!-- headline (functietitel) van de gebruiker -->
                            <p class="text-muted mb-0"><?= htmlspecialchars($gebruiker['headline']) ?></p>
                        </div>
                    </div>

                    <!-- emailadres van de gebruiker -->
                    <h5>Contact</h5>
                    <p><?= htmlspecialchars($gebruiker['email']) ?></p>

                    <!-- biografie van de gebruiker -->
                    <h5>Over mij</h5>
                    <p><?= htmlspecialchars($gebruiker['about']) ?></p>

                    <!-- vaardigheden van de gebruiker -->
                    <h5>Skills</h5>
                    <p><?= htmlspecialchars($gebruiker['skills']) ?></p>

                    <!-- interesses van de gebruiker -->
                    <h5>Interesse</h5>
                    <p><?= htmlspecialchars($gebruiker['interests']) ?></p>

                </div>
            </div>

            <!-- ============ POSTS VAN GEBRUIKER ============ -->
            <h4 class="mb-3">Posts</h4>
            <!-- loop door alle posts van deze gebruiker heen -->
            <?php foreach ($posts as $post): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <!-- tekst van de post -->
                        <p><?= htmlspecialchars($post['content']) ?></p>
                        <!-- datum en tijd van de post -->
                        <small class="text-muted">
                            <?= date('d-m-Y H:i', strtotime($post['created_at'])) ?>
                        </small>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>

</body>
</html>