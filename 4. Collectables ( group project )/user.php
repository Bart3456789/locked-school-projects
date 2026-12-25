<?php
session_start();              
require_once 'includes/db.php'; 

// controleren of er een user id in de URL staat anders terugsturen
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$user_id = (int) $_GET['id'];

// gebruiker ophalen op basis van het id uit de url
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// als de gebruiker niet bestaat terugsturen naar de homepage
if (!$user) {
    header('Location: index.php');
    exit();
}

// alle verzamelingen van deze gebruiker ophalen, nieuwste eerst
$stmt = $pdo->prepare('
    SELECT * FROM collections
    WHERE user_id = ?
    ORDER BY updated_at DESC
');
$stmt->execute([$user_id]);
$verzamelingen = $stmt->fetchAll(); 
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($user['name']) ?> – Collectables</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">Collectables</a>
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <span class="nav-link text-white">Hallo, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Uitloggen</a>
                    </li>
                <?php else: ?>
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
        <div class="row mb-4">
            <div class="col-md-2">
                <?php if (!empty($user['avatar_url'])): ?>
                    <img src="<?= htmlspecialchars($user['avatar_url']) ?>"
                        class="rounded-circle img-fluid"
                        alt="<?= htmlspecialchars($user['name']) ?>"
                        style="width: 100px; height: 100px; object-fit: cover;">
                <?php else: ?>
                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center"
                        style="width: 100px; height: 100px;">
                        <span class="text-white fs-3"><?= strtoupper($user['name'][0]) ?></span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-10">
                <h2><?= htmlspecialchars($user['name']) ?></h2>
                <?php if (!empty($user['bio'])): ?>
                    <p><?= htmlspecialchars($user['bio']) ?></p>
                <?php else: ?>
                    <p class="text-muted">Geen bio ingevuld.</p>
                <?php endif; ?>
                <p class="text-muted">Lid sinds: <?= date('d-m-Y', strtotime($user['created_at'])) ?></p>
                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user_id): ?>
                    <a href="user_bewerken.php" class="btn btn-outline-secondary btn-sm">Profiel bewerken</a>
                <?php endif; ?>
            </div>
        </div>
        <hr>
        <h4 class="mb-4">Verzamelingen van <?= htmlspecialchars($user['name']) ?></h4>
        <div class="row">
            <?php if (empty($verzamelingen)): ?>
                <p class="text-muted">Deze gebruiker heeft nog geen verzamelingen.</p>
            <?php else: ?>
                <?php foreach ($verzamelingen as $verzameling): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <?php if (!empty($verzameling['cover_url'])): ?>
                                <img src="<?= htmlspecialchars($verzameling['cover_url']) ?>"
                                    class="card-img-top"
                                    alt="<?= htmlspecialchars($verzameling['name']) ?>"
                                    style="height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-secondary" style="height: 200px;"></div>
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($verzameling['name']) ?></h5>
                                <p class="card-text"><?= htmlspecialchars($verzameling['description']) ?></p>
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
