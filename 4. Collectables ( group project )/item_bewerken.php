<?php
session_start();       
require_once 'includes/db.php'; 

// alleen als er ingelogde gebruiker is
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// controleren of er een item id in de URL staat
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$item_id = (int) $_GET['id'];

// item ophalen inclusief de eigenaar van de bijbehorende verzameling
// zo kunnen we controleren of de ingelogde gebruiker de eigenaar is
$stmt = $pdo->prepare('
    SELECT items.*, collections.user_id AS collectie_eigenaar_id, collections.id AS collection_id
    FROM items
    JOIN collections ON items.collection_id = collections.id
    WHERE items.id = ?
');
$stmt->execute([$item_id]);
$item = $stmt->fetch(); // één rij ophalen

// als het item niet bestaat: terugsturen naar de homepage
if (!$item) {
    header('Location: index.php');
    exit();
}

// controleren of de ingelogde gebruiker de eigenaar van de verzameling is
if ((int)$item['collectie_eigenaar_id'] !== (int)$_SESSION['user_id']) {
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
    // vbeschrijving mag maximaal 500 lang
    if (strlen($description) > 500) {
        $errors[] = 'Beschrijving mag maximaal 500 karakters zijn.';
    }

    // standaard de huidige afbeelding bewaren als er geen nieuwe wordt doorgestuurd
    $image_url = $item['image_url'];

    // controleren of er een nieuw bestand is doorgestuurd zonder fout
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        // bestandsextensie ophalen in kleine letters
        $extensie   = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $toegestaan = ['jpg', 'jpeg', 'png', 'gif', 'webp']; // type bestanden die allawed zijn

        if (!in_array($extensie, $toegestaan)) {
            $errors[] = 'Alleen jpg, png, gif en webp zijn toegestaan.';
        } else {
            // unieke bestandsnaam aanmaken om problemen te voorkomen
            $bestandsnaam = uniqid('item_') . '.' . $extensie;
            $pad = 'uploads/' . $bestandsnaam; 
            if (move_uploaded_file($_FILES['image']['tmp_name'], $pad)) {
                $image_url = $pad; // nieuwe afbeeldingpad overschrijft het oude
            } else {
                $errors[] = 'Uploaden mislukt, probeer opnieuw.';
            }
        }
    }

    // alleen opslaan als er geen fouten zijn
    if (empty($errors)) {
        // item bijwerken in de database met de nieuwe gegevens
        $stmt = $pdo->prepare('UPDATE items SET name = ?, description = ?, category = ?, image_url = ? WHERE id = ?');
        $stmt->execute([$name, $description, $category, $image_url, $item_id]);
        header('Location: collection.php?id=' . $item['collection_id']); // terug naar de verzameling
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Item bewerken – Collectables</title>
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
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="mb-4">Item bewerken</h2>
                <!-- foutmeldingen alleen tonen als er fouten zijn -->
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="item_bewerken.php?id=<?= $item_id ?>" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">Naam</label>
                        <input type="text" name="name" id="name" class="form-control"
                            value="<?= htmlspecialchars($item['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Beschrijving</label>
                        <textarea name="description" id="description" class="form-control" rows="3"><?= htmlspecialchars($item['description']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Categorie</label>
                        <input type="text" name="category" id="category" class="form-control"
                            value="<?= htmlspecialchars($item['category']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Huidige afbeelding</label><br>
                        <?php if (!empty($item['image_url'])): ?>
                            <img src="<?= htmlspecialchars($item['image_url']) ?>"
                                style="max-height: 150px; width: auto;" class="mb-2">
                        <?php else: ?>
                            <p class="text-muted">Geen afbeelding.</p>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Nieuwe afbeelding uploaden</label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/*">
                        <small class="text-muted">Laat leeg om de huidige afbeelding te bewaren.</small>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Opslaan</button>
                </form>
                <p class="mt-3"><a href="collection.php?id=<?= $item['collection_id'] ?>">Terug naar verzameling</a></p>
            </div>
        </div>
    </div>
</body>
</html>
