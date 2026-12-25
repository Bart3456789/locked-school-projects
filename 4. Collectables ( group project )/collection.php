<?php
session_start();              
require_once 'includes/db.php'; 

// controleren of er een id in de URL staat anders terugsturen naar de homepage
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$collection_id = (int) $_GET['id'];

// verzameling ophalen inclusief naam en ID van de eigenaar
$stmt = $pdo->prepare('
    SELECT collections.*, users.name AS eigenaar_naam, users.id AS eigenaar_id
    FROM collections
    JOIN users ON collections.user_id = users.id
    WHERE collections.id = ?
');
$stmt->execute([$collection_id]);
$verzameling = $stmt->fetch(); // één rij ophalen

// als de verzameling niet bestaat terug naar de homepage
if (!$verzameling) {
    header('Location: index.php');
    exit();
}

// verwijder de hele verzameling als de eigenaar op de verwijderknop heeft gedrukt
if (isset($_POST['verwijder']) && isset($_SESSION['user_id']) && $_SESSION['user_id'] == $verzameling['eigenaar_id']) {
    // verwijder alleen als het ID en user_id overeenkomen 
    $stmt = $pdo->prepare('DELETE FROM collections WHERE id = ? AND user_id = ?');
    $stmt->execute([$collection_id, $_SESSION['user_id']]);
    header('Location: index.php');
    exit();
}

// verwijder een item als de eigenaar op de itemverwijderknop heeft gedrukt
if (isset($_POST['verwijder_item']) && isset($_SESSION['user_id']) && $_SESSION['user_id'] == $verzameling['eigenaar_id']) {
    $item_id = (int) $_POST['item_id'];
    // verwijder alleen het item als het bij deze verzameling hoort
    $stmt = $pdo->prepare('DELETE FROM items WHERE id = ? AND collection_id = ?');
    $stmt->execute([$item_id, $collection_id]);
    header('Location: collection.php?id=' . $collection_id);
    exit();
}

// alle items van deze verzameling ophalen, nieuwste eerst
$stmt = $pdo->prepare('
    SELECT * FROM items
    WHERE collection_id = ?
    ORDER BY created_at DESC
');
$stmt->execute([$collection_id]);
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Verzameling – Collectables</title>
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
        <!-- naam van de verzameling laten zien -->
        <h2><?= htmlspecialchars($verzameling['name']) ?></h2>
        <p class="text-muted">
            Door: <?= htmlspecialchars($verzameling['eigenaar_naam']) ?> —
            <!-- datum omzetten van databaseformaat naar leesbaar Nederlands formaat -->
            Bijgewerkt: <?= date('d-m-Y', strtotime($verzameling['updated_at'])) ?>
        </p>
        <p><?= htmlspecialchars($verzameling['description']) ?></p>
        <!-- bewerkknoppen alleen tonen voor de eigenaar van de verzameling -->
        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $verzameling['eigenaar_id']): ?>
            <!-- knop om een nieuw item toe te voegen aan deze verzameling -->
            <a href="item_create.php?collection_id=<?= $verzameling['id'] ?>" class="btn btn-success mb-4">+ Item toevoegen</a>
            <!-- formulier voor het verwijderen van de hele verzameling -->
            <form method="POST" action="collection.php?id=<?= $verzameling['id'] ?>" class="d-inline">
                <button type="submit" name="verwijder" class="btn btn-danger mb-4"
                        onclick="return confirm('Weet je zeker dat je deze verzameling wilt verwijderen?')">
                    Verzameling verwijderen
                </button>
            </form>
        <?php endif; ?>
        <hr>
        <?php if (empty($items)): ?>
            <!-- bericht tonen als er nog geen items zijn -->
            <p class="text-muted">Nog geen items in deze verzameling.</p>
        <?php else: ?>
            <!-- items in een responsive Bootstrap-raster weergeven -->
            <div class="row row-cols-auto g-3">
                <?php foreach ($items as $item): ?>
                    <div class="col">
                        <div class="card">
                            <?php if (!empty($item['image_url'])): ?>
                                <!-- afbeelding van het item tonen als die beschikbaar is -->
                                <img src="<?= htmlspecialchars($item['image_url']) ?>"
                                    class="card-img-top"
                                    alt="<?= htmlspecialchars($item['name']) ?>"
                                    style="width: auto; height: auto; max-width: 100%;">
                            <?php endif; ?>
                            <div class="card-body">
                                <!-- naam van het item -->
                                <h6 class="card-title"><?= htmlspecialchars($item['name']) ?></h6>
                                <!-- korte beschrijving van het item -->
                                <p class="card-text"><small><?= htmlspecialchars($item['description']) ?></small></p>
                                <?php if (!empty($item['category'])): ?>
                                    <!-- categorie als badge tonen als die is ingevuld -->
                                    <span class="badge bg-secondary"><?= htmlspecialchars($item['category']) ?></span>
                                <?php endif; ?>
                                <!-- alleen eigenaar ziet bewerken en verwijderen knoppen -->
                                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $verzameling['eigenaar_id']): ?>
                                    <div class="mt-2">
                                        <!-- knop om naar de bewerkpagina van dit item te gaan -->
                                        <a href="item_bewerken.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-primary">Bewerken</a>
                                        <!-- formulier voor het verwijderen van dit item -->
                                        <form method="POST" action="collection.php?id=<?= $collection_id ?>" class="d-inline">
                                            <!-- hidden input stuurt het item-ID mee via POST -->
                                            <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                            <button type="submit" name="verwijder_item" class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Weet je zeker dat je dit item wilt verwijderen?')">
                                                Verwijderen
                                            </button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
