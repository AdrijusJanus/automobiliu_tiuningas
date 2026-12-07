<!DOCTYPE html>
<html lang="lt">
<head>
<meta charset="utf-8">
<title><?php echo $pavadinimas; ?></title>
<link rel="stylesheet" href="stilius.css">
</head>
<body>
<div class="meniu">
  <a href="index.php">Pradžia</a>
<?php
$role = role();

if ($role == 'klientas') {
    echo '<a href="markes.php">Markės</a>';
    echo '<a href="uzsakymai.php">Mano užsakymai</a>';
    echo '<a href="klausimai.php">Klausimai</a>';
    echo '<a href="duk.php">DUK</a>';
    echo '<a href="atsiliepimai.php">Atsiliepimai</a>';
    echo '<a href="profilis.php">Profilis</a>';
    echo '<a href="atsijungimas.php">Atsijungti</a>';
} elseif ($role == 'pardavejas') {
    echo '<a href="prekes.php">Prekės</a>';
    echo '<a href="klausimai.php">Klausimai</a>';
    echo '<a href="atsiliepimai.php">Atsiliepimai</a>';
    echo '<a href="atsijungimas.php">Atsijungti</a>';
} elseif ($role == 'mechanikas') {
    echo '<a href="darbai.php">Montavimo darbai</a>';
    echo '<a href="atsiliepimai.php">Atsiliepimai</a>';
    echo '<a href="atsijungimas.php">Atsijungti</a>';
} else {
    echo '<a href="prisijungimas.php">Prisijungti</a>';
    echo '<a href="registracija.php">Registruotis</a>';
}
?>
</div>

<?php
// Kliento sparčiosios nuorodos į du profilyje pasirinktus automobilius
if ($role == 'klientas') {
    $kliento_id = $_SESSION['id'];
    $greitos = gauti_visus("SELECT modelis.id, modelis.pavadinimas, marke.pavadinimas AS marke
                            FROM klientas
                            JOIN modelis ON modelis.id = klientas.modelis1_id OR modelis.id = klientas.modelis2_id
                            JOIN marke ON marke.id = modelis.marke_id
                            WHERE klientas.naudotojas_id = $kliento_id");
    if (count($greitos) > 0) {
        echo '<div class="greitos">Sparčiosios nuorodos: ';
        foreach ($greitos as $g) {
            echo '<a href="tiuningas.php?modelis=' . $g['id'] . '">' . e($g['marke'] . ' ' . $g['pavadinimas']) . '</a> ';
        }
        echo '</div>';
    }
}
?>
<div class="turinys">
