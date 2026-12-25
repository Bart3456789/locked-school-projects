<?php
session_start();               
require_once 'includes/db.php'; 

// alleen toegankelijk voor ingelogde gebruikers
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// controleren of er een collection id in de URL staat
if (!isset($_GET['collection_id'])) {
    header('Location: index.php');
    exit();
}

$collection_id = (int) $_GET['collection_id'];

// controleren of de verzameling bestaat én van de ingelogde gebruiker is
$stmt = $pdo->prepare('SELECT * FROM collections WHERE id = ? AND user_id = ?');
$stmt->execute([$collection_id, $_SESSION['user_id']]);
$verzameling = $stmt->fetch();

if (!$verzameling) {
    // verzameling niet gevonden of geen eigenaar: terugsturen
    header('Location: index.php');
    exit();
}

$errors = []; // array voor foutmeldingen

// alleen verwerken als het formulier via POST is verstuurd
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']);         
    $description = trim($_POST['description']); 
    $category    = trim($_POST['category']);    

    // naam is verplicht
    if ($name === '') {
        $errors[] = 'Naam is verplicht.';
    }
    // beschrijving mag maximaal 500 tekens zijn
    if (strlen($description) > 500) {
        $errors[] = 'Beschrijving mag maximaal 500 karakters zijn.';
    }

    $image_url = null; // geen afbeelding

    // controleren of er een bestand is doorgestuurd zonder fout
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $extensie   = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $toegestaan = ['jpg', 'jpeg', 'png', 'gif', 'webp']; // toegestane extensies

        if (!in_array($extensie, $toegestaan)) {
            $errors[] = 'Alleen jpg, png, gif en webp zijn toegestaan.';
        } else {
            // unieke bestandsnaam aanmaken om problemen te voorkomen
            $bestandsnaam = uniqid('item_') . '.' . $extensie;
            $pad = 'uploads/' . $bestandsnaam;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $pad)) {
                $image_url = $pad;
            } else {
                $errors[] = 'Uploaden mislukt, probeer opnieuw.';
            }
        }
    }

    // alleen opslaan als er geen fouten zijn
    if (empty($errors)) {
        // nieuw item invoegen in de database en gekoppeld aan de huidige verzameling
        $stmt = $pdo->prepare('INSERT INTO items (collection_id, name, description, category, image_url) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$collection_id, $name, $description, $category, $image_url]);
        header('Location: collection.php?id=' . $collection_id); 
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Item toevoegen – Collectables</title>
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
                <!-- naam van de verzameling tonen -->
                <h2 class="mb-4">Item toevoegen aan: <?= htmlspecialchars($verzameling['name']) ?></h2>
                <!-- foutmeldingen alleen tonen als er fouten zijn -->
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="item_create.php?collection_id=<?= $collection_id ?>" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">Naam</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Beschrijving</label>
                        <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Categorie</label>
                        <input type="text" name="category" id="category" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Afbeelding</label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Toevoegen</button>
                </form>
                <p class="mt-3"><a href="collection.php?id=<?= $collection_id ?>">Terug naar verzameling</a></p>
            </div>
        </div>
    </div>
</body>
</html>
