<?php
session_start();
require_once 'connect.php';
require_once 'functions.php';

$pageTitle = 'Registracija - Newsweek';
$activeNav = 'admin';
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ime = trim($_POST['ime'] ?? '');
    $prezime = trim($_POST['prezime'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['pass'] ?? '';
    $passwordRepeat = $_POST['passRep'] ?? '';

    if ($ime === '' || $prezime === '' || $username === '') {
        $errors[] = 'Ime, prezime i korisničko ime su obavezni.';
    }
    if (strlen($username) < 3 || strlen($username) > 50) {
        $errors[] = 'Korisničko ime mora imati od 3 do 50 znakova.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Lozinka mora imati barem 6 znakova.';
    }
    if ($password !== $passwordRepeat) {
        $errors[] = 'Lozinke nisu iste.';
    }

    if (!$errors) {
        $stmt = mysqli_prepare($dbc, 'SELECT id FROM korisnik WHERE korisnicko_ime = ?');
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $usernameExists = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        if ($usernameExists) {
            $errors[] = 'Korisničko ime već postoji.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $level = 0;
            $stmt = mysqli_prepare(
                $dbc,
                'INSERT INTO korisnik (ime, prezime, korisnicko_ime, lozinka, razina)
                 VALUES (?, ?, ?, ?, ?)'
            );
            mysqli_stmt_bind_param($stmt, 'ssssi', $ime, $prezime, $username, $hash, $level);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $success = 'Korisnik je uspješno registriran. Možeš se prijaviti na stranici Administracija.';
        }
    }
}

require 'header.php';
?>
<main class="main-content">
    <section class="form-section compact-form" aria-labelledby="register-title">
        <p class="article-category">Korisnički račun</p>
        <h1 id="register-title">Registracija</h1>

        <?php if ($success !== ''): ?>
            <div class="message-box message-success"><?= h($success) ?></div>
        <?php endif; ?>
        <?php if ($errors): ?>
            <div class="message-box message-error">
                <?php foreach ($errors as $error): ?>
                    <p><?= h($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form class="news-form" id="registration-form" action="registracija.php" method="POST" novalidate>
            <div class="form-item">
                <label for="ime">Ime</label>
                <input type="text" id="ime" name="ime" value="<?= h($_POST['ime'] ?? '') ?>" required>
                <span class="field-message" data-for="ime"></span>
            </div>
            <div class="form-item">
                <label for="prezime">Prezime</label>
                <input type="text" id="prezime" name="prezime" value="<?= h($_POST['prezime'] ?? '') ?>" required>
                <span class="field-message" data-for="prezime"></span>
            </div>
            <div class="form-item">
                <label for="username">Korisničko ime</label>
                <input type="text" id="username" name="username" maxlength="50" value="<?= h($_POST['username'] ?? '') ?>" required>
                <span class="field-message" data-for="username"></span>
            </div>
            <div class="form-item">
                <label for="pass">Lozinka</label>
                <input type="password" id="pass" name="pass" required>
                <span class="field-message" data-for="pass"></span>
            </div>
            <div class="form-item">
                <label for="passRep">Ponovi lozinku</label>
                <input type="password" id="passRep" name="passRep" required>
                <span class="field-message" data-for="passRep"></span>
            </div>
            <div class="form-actions">
                <button type="submit" class="button">Registriraj se</button>
            </div>
        </form>
    </section>
</main>
<?php
mysqli_close($dbc);
require 'footer.php';
