<?php
session_start();
require_once 'assets/db.php';

// controleer of het formulier verstuurd is
if ($_SERVER['REQUEST_METHOD'] == 'POST'){

    // haal alle ingevulde velden op uit het formulier
    $naam       = $_POST['naam'];
    $email      = $_POST['email'];
    $wachtwoord = $_POST['password'];
    $wachtwoord2= $_POST['repeat-password'];

    // controleer of alle velden ingevuld zijn
    // empty() checkt of een veld leeg is
    // || betekent "of" — als één veld leeg is geldt de fout al
    if (empty($naam) || empty($email) || empty($wachtwoord) || empty($wachtwoord2)){
        $fout = "Vul alle velden in!";

    // controleer of de twee wachtwoorden overeenkomen
    } else if ($wachtwoord != $wachtwoord2){
        $fout = "Wachtwoorden komen niet overeen!";

    } else {
        // hash het wachtwoord zodat het veilig opgeslagen wordt
        // password_hash() maakt van "welkom123" een onleesbare code
        $wachtwoord = password_hash($wachtwoord, PASSWORD_DEFAULT);

        // sla de nieuwe gebruiker op in de database
        // headline, about, skills en interests beginnen leeg
        $sql = $db->prepare("INSERT INTO users (name, email, password, headline, about, skills, interests) VALUES (?, ?, ?, '', '', '', '')");
        $sql->execute([$naam, $email, $wachtwoord]);

        // stuur door naar de loginpagina na succesvolle registratie
        header('Location: login.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Registreren - Mon-In</title>
    <!-- Bootstrap: zorgt voor mooie styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">

                <h2 class="mb-4">Registreren</h2>

                <!-- foutmelding tonen als er iets mis is -->
                <?php if (isset($fout)): ?>
                    <div class="alert alert-danger">
                        <?= $fout ?>
                    </div>
                <?php endif; ?>

                <!-- ============ REGISTREER FORMULIER ============ -->
                <!-- action="register.php" stuurt het formulier naar zichzelf -->
                <form method="POST" action="register.php">
                    <div class="mb-3">
                        <label>Volle naam</label>
                        <!-- value= bewaart de ingevulde naam als er een fout is -->
                        <input type="text" name="naam" class="form-control" value="<?= isset($_POST['naam']) ? htmlspecialchars($_POST['naam']) : '' ?>">
                    </div>
                    <div class="mb-3">
                        <label>E-mail</label>
                        <!-- value= bewaart het ingevulde emailadres als er een fout is -->
                        <input type="text" name="email" class="form-control" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <!-- type="password" verbergt wat je typt met stipjes -->
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Repeat Password</label>
                        <input type="password" name="repeat-password" class="form-control">
                    </div>
                    <!-- knop om het formulier te versturen -->
                    <button type="submit" class="btn btn-primary w-100">Registreren</button>
                </form>

            </div>
        </div>
    </div>

</body>
</html>