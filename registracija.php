<?php
require 'db.php';

$klaida = '';
$zinute = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $vardas = s($_POST['vardas']);
    $pavarde = s($_POST['pavarde']);
    $el_pastas = s($_POST['el_pastas']);
    $tel_nr = s($_POST['tel_nr']);
    $slaptazodis = $_POST['slaptazodis'];


    $jau_yra = gauti_viena("SELECT id FROM naudotojas WHERE el_pastas = '$el_pastas'");

    // Duomenų tikrinimas
    if ($vardas == '' || $pavarde == '') {
        $klaida = 'Įveskite vardą ir pavardę.';
    } elseif (!filter_var($el_pastas, FILTER_VALIDATE_EMAIL)) {
        $klaida = 'Neteisingas el. pašto adresas.';
    } elseif (strlen($slaptazodis) < 8) {
        $klaida = 'Slaptažodis turi būti bent 8 simbolių.';
    } elseif ($slaptazodis != $_POST['slaptazodis2']) {
        $klaida = 'Slaptažodžiai nesutampa.';
    } elseif ($jau_yra) {
        $klaida = 'Toks el. paštas jau užregistruotas.';
    } else {
        // Slaptažodis išsaugomas užšifruotas
        $sifruotas = password_hash($slaptazodis, PASSWORD_DEFAULT);

        mysqli_query($conn, "INSERT INTO naudotojas (vardas, pavarde, el_pastas, slaptazodis, registracijos_data)
                             VALUES ('$vardas', '$pavarde', '$el_pastas', '$sifruotas', CURDATE())");

   
        $naujas_id = mysqli_insert_id($conn);
        mysqli_query($conn, "INSERT INTO klientas (naudotojas_id, tel_nr) VALUES ($naujas_id, '$tel_nr')");

        $zinute = 'Registracija sėkminga. Dabar galite prisijungti.';
    }
}

require 'header.php';
?>

<h1>Registracija</h1>
<p class="klaida"><?php echo $klaida; ?></p>
<p class="zinute"><?php echo $zinute; ?></p>

<form method="post">
  Vardas:<br><input type="text" name="vardas"><br>
  Pavardė:<br><input type="text" name="pavarde"><br>
  El. paštas:<br><input type="text" name="el_pastas"><br>
  Telefonas:<br><input type="text" name="tel_nr"><br>
  Slaptažodis:<br><input type="password" name="slaptazodis"><br>
  Pakartokite slaptažodį:<br><input type="password" name="slaptazodis2"><br><br>
  <button type="submit">Registruotis</button>
</form>


