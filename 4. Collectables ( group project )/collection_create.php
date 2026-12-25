<?php
session_start();
require_once 'includes/db.php';

// controleren of de gebruiker is ingelogd; zo niet, doorsturen naar de loginpagina
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$errors = []; // array foutmeldingen

// alleen verwerken als het formulier via POST is verstuurd
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']);        // naam ophalen en witruimte verwijderen
    $description = trim($_POST['description']); // beschrijving ophalen en witruimte verwijderen

    // naam is verplicht
    if ($name === '') {
        $errors[] = 'Naam is verplicht';
    }
    // beschrijving maximaal 500
    if (strlen($description) > 500) {
        $errors[] = 'Beschrijfing mag max 500 takens';
    }

    $cover_url = null; // geen coverafbeelding

    // controleren of er een bestand is geüpload en geen uploadfout is
    if (isset($_FILES['cover']) && $_FILES['cover']['error'] === 0) {
        $extensie  = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
        $toegestaan = ['jpg', 'jpeg', 'png', 'gif', 'webp']; // lijst van toegestane extensies

        if (!in_array($extensie, $toegestaan)) {
            // extensie is niet toegestaan
            $errors[] = 'Alleen jpg, png, gif en webp zijn toegestaan';
        } else {
            // unieke bestandsnaam genereren zodat bestanden elkaar niet verwijderen
            $bestandsnaam = uniqid('cover_') . '.' . $extensie;
            $pad = 'uploads/' . $bestandsnaam;
            if (move_uploaded_file($_FILES['cover']['tmp_name'], $pad)) {
                $cover_url = $pad;
            } else {
                $errors[] = 'Uploaden mislukt, probeer opnieuw.';
            }
        }
    }

    // alleen opslaan als er geen fouten zijn
    if (empty($errors)) {
        // nieuwe verzameling invoegen in de database met de ingelogde gebruiker als eigenaar
        $stmt = $pdo->prepare('INSERT INTO collections (user_id, name, description, cover_url) VALUES (?, ?, ?, ?)');
        $stmt->execute([$_SESSION['user_id'], $name, $description, $cover_url]);
        header('Location: index.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Verzameling aanmaken – Collectables</title>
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
                    <!-- niet ingelogd inlog en registratielinks -->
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
                <h2 class="mb-4">Nieuwe verzameling aanmaken</h2>
                <!-- foutmeldingen alleen tonen als er fouten zijn -->
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="collection_create.php" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">Naam</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Beschrijving</label>
                        <textarea name="description" id="description" class="form-control" rows="5"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="cover" class="form-label">Cover afbeelding</label>
                        <input type="file" name="cover" id="cover" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Aanmaken</button>
                </form>
                <p class="mt-3"><a href="index.php">Terug naar overzicht</a></p>
            </div>
        </div>
    </div>
</body>
</html>