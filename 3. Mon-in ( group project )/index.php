<?php
session_start();
require_once 'assets/db.php';

// sessie ID gebruiken om te checken of jij een post al geliket hebt
$session_id = session_id();

// haal alle posts op met naam, avatar en headline van de auteur
// COUNT: telt het aantal likes per post
// SUM: checkt of jij (jouw sessie_id) deze post al geliket hebt → geeft 1 of 0 terug
// LEFT JOIN: koppelt users en likes tabellen aan de posts tabel
// GROUP BY: groepeert per post zodat COUNT correct telt
$query = $db->prepare("
    SELECT posts.*, users.name, users.avatar, users.headline,
    COUNT(likes.id) as aantal_likes,
    SUM(likes.session_id = ?) as heeft_geliket
    FROM posts
    LEFT JOIN users ON posts.user_id = users.id
    LEFT JOIN likes ON posts.id = likes.post_id
    GROUP BY posts.id
    ORDER BY posts.created_at DESC
");
$query->execute([$session_id]);
$posts = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Mon-In</title>
    <!-- Bootstrap: zorgt voor mooie styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- ============ NAVBAR ============ -->
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <!-- logo links, klikt terug naar homepagina -->
            <a class="navbar-brand fw-bold" href="index.php">Mon-IN</a>
            <div>
                <!-- home knop -->
                <a href="index.php" class="btn btn-outline-light btn-sm me-2">Home</a>
                <!-- als je ingelogd bent: toon profiel en uitloggen -->
                <!-- anders: toon login en registreren -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="user.php?id=<?= $_SESSION['user_id'] ?>" class="btn btn-outline-light btn-sm me-2">Profiel</a>
                    <a href="logout.php" class="btn btn-light btn-sm">Uitloggen</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-light btn-sm me-2">Login</a>
                    <a href="register.php" class="btn btn-light btn-sm">Registreren</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- ============ NIEUW BERICHT FORMULIER ============ -->
        <!-- alleen zichtbaar als je ingelogd bent -->
        <!-- anders weet PHP niet van wie het bericht is -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <h5>Nieuw bericht</h5>
                    <form method="POST" action="post.php">
                        <div class="mb-3">
                            <!-- required: voorkomt dat je een leeg bericht plaatst -->
                            <textarea name="content" class="form-control" rows="3" placeholder="Wat wil je delen?" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Plaatsen</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- ============ POSTS LOOP ============ -->
        <!-- foreach herhaalt de HTML voor elke post in de lijst -->
        <?php foreach ($posts as $post): ?>
            <div class="card mb-3">
                <div class="card-body">

                    <!-- bovenste rij: profielfoto + naam + headline -->
                    <div class="d-flex align-items-center mb-2">
                        <!-- profielfoto -->
                        <img src="<?= $post['avatar'] ?>" class="rounded-circle me-3" style="width: 48px; height: 48px; object-fit: cover;">
                        <div>
                            <!-- naam als klikbare link naar het profiel van de auteur -->
                            <a href="user.php?id=<?= $post['user_id'] ?>" class="fw-bold text-decoration-none text-dark">
                                <?= htmlspecialchars($post['name']) ?>
                            </a>
                            <!-- headline (functietitel) van de auteur -->
                            <div class="text-muted small"><?= htmlspecialchars($post['headline']) ?></div>
                        </div>
                    </div>

                    <!-- bericht tekst -->
                    <!-- htmlspecialchars() beschermt tegen XSS aanvallen -->
                    <p><?= htmlspecialchars($post['content']) ?></p>

                    <!-- datum en tijd van het bericht -->
                    <!-- date() maakt van de database datum een leesbare datum -->
                    <small class="text-muted">
                        <?= date('d-m-Y H:i', strtotime($post['created_at'])) ?>
                    </small>

                    <!-- ============ LIKE KNOP ============ -->
                    <!-- als je al geliket hebt: rood hartje, anders wit hartje -->
                    <div class="mt-2">
                        <a href="like.php?id=<?= $post['id'] ?>" class="text-decoration-none">
                            <?php if ($post['heeft_geliket']): ?>
                                ❤️
                            <?php else: ?>
                                🤍
                            <?php endif; ?>
                            <!-- aantal likes tonen naast het hartje -->
                            <?= $post['aantal_likes'] ?>
                        </a>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>

    </div>
</body>
</html>