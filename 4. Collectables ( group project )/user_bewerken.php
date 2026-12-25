<?php
session_start();              
require_once 'includes/db.php'; 

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// huidige gebruikersgegevens ophalen om de formuliervelden voor in te vullen
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(); 

$errors = []; 

// alleen verwerken als het formulier via post is verstuurd
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']); 
    $bio  = trim($_POST['bio']); 

    // naam is verplicht
    if ($name === '') {
        $errors[] = 'Naam is verplicht.';
    }
    // bio mag maximaal 200 tekens zijn
    if (strlen($bio) > 200) {
        $errors[] = 'Bio mag maximaal 200 karakters zijn.';
    }

    // standaard de huidige profielfoto bewaren als er geen nieuwe wordt doorgestuurd
    $avatar_url = $user['avatar_url'];

    // controleren of er een nieuw bestand is doorgestuurd zonder fout
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {
        $extensie   = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
        $toegestaan = ['jpg', 'jpeg', 'png', 'gif', 'webp']; 

        if (!in_array($extensie, $toegestaan)) {
            $errors[] = 'Alleen jpg, png, gif en webp zijn toegestaan.';
        } else {
            // unieke bestandsnaam aanmaken om problemen te voorkomen
            $bestandsnaam = uniqid('avatar_') . '.' . $extensie;
            $pad          = 'uploads/' . $bestandsnaam; 

            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $pad)) {
                $avatar_url = $pad; 
            } else {
                $errors[] = 'Uploaden mislukt, probeer opnieuw.';
            }
        }
    }

    if (empty($errors)) {
        // gebruiker bijwerken in de database met de nieuwe naam bio en avatar
        $stmt = $pdo->prepare('UPDATE users SET name = ?, bio = ?, avatar_url = ? WHERE id = ?');
        $stmt->execute([$name, $bio, $avatar_url, $_SESSION['user_id']]);
        // sessienaam bijwerken zodat de navbar meteen de nieuwe naam toont
        $_SESSION['user_name'] = $name;
        header('Location: user.php?id=' . $_SESSION['user_id']);
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Profiel bewerken – Collectables</title>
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
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="mb-4">Profiel bewerken</h2>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="user_bewerken.php" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">Naam</label>
                        <input type="text" name="name" id="name" class="form-control"
                            value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="bio" class="form-label">Bio</label>
                        <textarea name="bio" id="bio" class="form-control" rows="3"><?= htmlspecialchars($user['bio']) ?></textarea>
                        <small class="text-muted">Maximaal 200 karakters</small>
                    </div>
                    <div class="mb-3">
                        <label for="avatar" class="form-label">Profielfoto</label>
                        <?php if (!empty($user['avatar_url'])): ?>
                            <div class="mb-2">
                                <img src="<?= htmlspecialchars($user['avatar_url']) ?>"
                                    class="rounded-circle"
                                    style="width: 60px; height: 60px; object-fit: cover;">
                                <small class="text-muted ms-2">Huidige foto</small>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="avatar" id="avatar" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Opslaan</button>
                </form>
                <p class="mt-3"><a href="user.php?id=<?= $_SESSION['user_id'] ?>">Terug naar profiel</a></p>
            </div>
        </div>
    </div>
</body>
</html>
