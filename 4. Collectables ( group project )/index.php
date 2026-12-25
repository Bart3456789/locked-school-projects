<?php
session_start();            
require_once 'includes/db.php'; 

// alle verzamelingen ophalen, inclusief de naam en het ID van de eigenaar
// gesorteerd op meest recent bijgewerkt
$stmt = $pdo->prepare('
    SELECT collections.*, users.name AS eigenaar_naam, users.id AS eigenaar_id
    FROM collections
    JOIN users ON collections.user_id = users.id
    ORDER BY collections.updated_at DESC
');
$stmt->execute();
$verzamelingen = $stmt->fetchAll(); 
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Collectables</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">Collectables</a>
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- ingelogde gebruiker naam tonen en uitlogknop -->
                    <li class="nav-item">
                        <span class="nav-link text-white">Hallo, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Uitloggen</a>
                    </li>
                <?php else: ?>
                    <!-- niet ingelogd inlog en registratielinks tonen -->
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Inloggen</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Registreren</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <div class="container mt-5">
        <h2 class="mb-4">Alle verzamelingen</h2>
        <!-- knop voor nieuwe verzameling alleen zichtbaar als gebruiker is ingelogd -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="collection_create.php" class="btn btn-success mb-4">+ Nieuwe verzameling</a>
        <?php endif; ?>
        <div class="row">
            <?php if (empty($verzamelingen)): ?>
                <p class="text-muted">Er zijn nog geen verzamelingen.</p>
            <?php else: ?>
                <?php foreach ($verzamelingen as $verzameling): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <?php if (!empty($verzameling['cover_url'])): ?>
                                <!-- coverafbeelding tonen als die er is -->
                                <img src="<?= htmlspecialchars($verzameling['cover_url']) ?>"
                                    class="card-img-top"
                                    alt="<?= htmlspecialchars($verzameling['name']) ?>"
                                    style="height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <!-- grijze placeholder als er geen cover is -->
                                <div class="bg-secondary" style="height: 200px;"></div>
                            <?php endif; ?>
                            <div class="card-body">
                                <!-- naam van de verzameling -->
                                <h5 class="card-title"><?= htmlspecialchars($verzameling['name']) ?></h5>
                                <!-- beschrijving van de verzameling -->
                                <p class="card-text"><?= htmlspecialchars($verzameling['description']) ?></p>
                                <p class="card-text">
                                    <!-- klikbare link naar het profiel van de eigenaar -->
                                    <small class="text-muted">Door: <a href="user.php?id=<?= $verzameling['eigenaar_id'] ?>"><?= htmlspecialchars($verzameling['eigenaar_naam']) ?></a></small>
                                </p>
                                <p class="card-text">
                                    <small class="text-muted">Bijgewerkt: <?= date('d-m-Y', strtotime($verzameling['updated_at'])) ?></small>
                                </p>
                                <a href="collection.php?id=<?= $verzameling['id'] ?>" class="btn btn-primary btn-sm">Bekijken</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
