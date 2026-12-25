<?php
session_start();           
require_once 'includes/db.php'; 

$errors = []; 

// alleen verwerken als het formulier via POST is verstuurd
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);   
    $password = $_POST['password'];  

    // e-mail mag niet leeg zijn
    if ($email === '') {
        $errors[] = 'email is verplicht';
    }
    // wachtwoord mag niet leeg zijn
    if ($password === '') {
        $errors[] = 'password is verplicht';
    }

    // alleen inloggen proberen als er geen fouten zijn
    if (empty($errors)) {
        // gebruiker opzoeken in de database op basis van e-mailadres
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(); 

        // controleren of gebruiker bestaat en wachtwoord klopt (password_verify vergelijkt met de hash)
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id']; 
            $_SESSION['user_name'] = $user['name']; 
            header('Location: index.php');    
            exit();
        } else {
            $errors[] = 'Email of wachtwoord is onjuist';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inloggen Collectables</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="mb-4">Inloggen</h2>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <!-- elke foutmelding op een eigen regel -->
                            <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <!-- het formulier stuurt de data via POST naar dezelfde pagina -->
                <form method="POST" action="login.php">
                    <div class="mb-3">
                        <label for="email" class="from-label">E-mail</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Wachtwoord</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Inloggen</button>
                </form>
                <p class="mt-3">Nog geen account? <a href="register.php">Registreren</a></p>
            </div>
        </div>
    </div>
</body>
</html>