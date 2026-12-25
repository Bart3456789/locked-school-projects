<?php
require_once 'includes/db.php';
$errors = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    // info controlle
    if ($name === ''){
        $errors[] = 'Naam is verplicht';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = 'Voer een geldig email in';
    }
    if (strlen($password) < 6){
        $errors[] = 'wachtwoord the kort minimaal 6 tekens';
    }
    if ($password !== $password_confirm){
        $errors[] = 'wachtwoord komt niet overeen';
    }
    // aleen verder als er geen fouten zijn
    if (empty($errors)){
        // kijkt of de email in gebruik is
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if($stmt->fetch()){
            $errors[] = 'dit email is in gebruik';
        } else {
            // password hachen
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            // Sla niewe user in db
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, $hashed]);
            // stuur user naar login pagina na aanmaking van account
            header('Location: login.php');
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registreren Collectable</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="mb-4">Registreren</h2>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach($errors as $error): ?>
                            <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="register.php">
                    <div class="mb-3">
                        <label for="name" class="form-label">Naam</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="text" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Wachtwoord</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirm" class="form-label">Wachtwoord bevestigen</label>
                        <input type="password" name="password_confirm" id="password_confirm" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Registreren</button>
                </form>
                <p class="mt-3">Al een account?<a href="login.php">Inloggen</a></p>
            </div>
        </div>
    </div>
</body>
</html>

