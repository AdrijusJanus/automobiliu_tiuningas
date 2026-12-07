<?php
require 'db.php';

$klaida = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $el_pastas = s($_POST['el_pastas']);
    $naudotojas = gauti_viena("SELECT * FROM naudotojas WHERE el_pastas = '$el_pastas'");

    if (!$naudotojas || !password_verify($_POST['slaptazodis'], $naudotojas['slaptazodis'])) {
        $klaida = 'Neteisingas el. paštas arba slaptažodis.';
    } else {
        $id = $naudotojas['id'];
        $_SESSION['id'] = $id;
        $_SESSION['vardas'] = $naudotojas['vardas'];

        $pardavejas = gauti_viena("SELECT * FROM pardavejas WHERE naudotojas_id = $id");
        $mechanikas = gauti_viena("SELECT * FROM mechanikas WHERE naudotojas_id = $id");
        if ($pardavejas) {
            $_SESSION['role'] = 'pardavejas';
            header('Location: prekes.php');
        } elseif ($mechanikas) {
            $_SESSION['role'] = 'mechanikas';
            header('Location: darbai.php');
        } else {
            $_SESSION['role'] = 'klientas';
            header('Location: markes.php');
        }
        exit;
    }
}

require 'header.php';
?>

<h1>Prisijungimas</h1>
<p class="klaida"><?php echo $klaida; ?></p>

<form method="post">
  El. paštas:<br><input type="text" name="el_pastas"><br>
  Slaptažodis:<br><input type="password" name="slaptazodis"><br><br>
  <button type="submit">Prisijungti</button>
</form>


