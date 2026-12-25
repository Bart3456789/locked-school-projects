<?php
session_start();
require_once 'assets/db.php';

// controleer of het formulier verstuurd is
if ($_SERVER['REQUEST_METHOD'] == 'POST'){

    // haal de ingevulde velden op uit het formulier
    $email = $_POST['email'];
    $wachtwoord = $_POST['wachtwoord'];

    // zoek de gebruiker op in de database via het emailadres
    $sql = $db->prepare("SELECT * FROM users WHERE email = ?");
    $sql->execute([$email]);
    $gebruiker = $sql->fetch(PDO::FETCH_ASSOC);

    // controleer of de gebruiker bestaat EN het wachtwoord klopt
    // password_verify() vergelijkt het ingetypte wachtwoord met de gehashte versie in de database
    if ($gebruiker && password_verify($wachtwoord, $gebruiker['password'])){
        // sla het user_id op in de sessie zodat PHP onthoudt wie er ingelogd is
        $_SESSION['user_id'] = $gebruiker['id'];
        // stuur door naar de homepagina
        header('Location: index.php');
        exit;
    } else {
        // wachtwoord of email klopt niet, sla foutmelding op
        $fout = "Email of wachtwoord klopt niet!";
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Inloggen - Mon-In</title>
    <!-- Bootstrap: zorgt voor mooie styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">

                <h2 class="mb-4">Inloggen</h2>

                <!-- foutmelding tonen als email of wachtwoord niet klopt -->
                <?php if (isset($fout)): ?>
                    <div class="alert alert-danger">
                        <?= $fout ?>
                    </div>
                <?php endif; ?>

                <!-- ============ LOGIN FORMULIER ============ -->
                <!-- action="login.php" stuurt het formulier naar zichzelf -->
                <!-- method="POST" zodat de data niet zichtbaar is in de URL -->
                <form method="POST" action="login.php">
                    <div class="mb-3">
                        <label>E-mail</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Wachtwoord</label>
                        <!-- type="password" verbergt wat je typt met stipjes -->
                        <input type="password" name="wachtwoord" class="form-control">
                    </div>
                    <!-- knop om het formulier te versturen -->
                    <button type="submit" class="btn btn-primary w-100">Inloggen</button>
                    <!-- link naar registreren als je nog geen account hebt -->
                    <a href="register.php" class="">Geen account</a>
                </form>

            </div>
        </div>
    </div>

</body>
</html>