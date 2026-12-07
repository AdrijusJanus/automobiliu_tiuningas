<?php
require 'db.php';
tik_rolei('klientas');

$kliento_id = $_SESSION['id'];
$zinute = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tel_nr = s($_POST['tel_nr']);


    $modelis1 = (int)$_POST['modelis1'];
    if ($modelis1 == 0) {
        $modelis1 = 'NULL';
    }
    $modelis2 = (int)$_POST['modelis2'];
    if ($modelis2 == 0) {
        $modelis2 = 'NULL';
    }

    mysqli_query($conn, "UPDATE klientas SET tel_nr = '$tel_nr', modelis1_id = $modelis1, modelis2_id = $modelis2
                         WHERE naudotojas_id = $kliento_id");
    $zinute = 'Profilis išsaugotas.';
}

$klientas = gauti_viena("SELECT naudotojas.vardas, naudotojas.pavarde, naudotojas.el_pastas, klientas.*
                         FROM klientas JOIN naudotojas ON naudotojas.id = klientas.naudotojas_id
                         WHERE klientas.naudotojas_id = $kliento_id");
$modeliai = gauti_visus("SELECT modelis.id, modelis.pavadinimas, marke.pavadinimas AS marke
                         FROM modelis JOIN marke ON marke.id = modelis.marke_id
                         ORDER BY marke.pavadinimas, modelis.pavadinimas");

require 'header.php';
?>

<h1>Mano profilis</h1>
<p class="zinute"><?php echo $zinute; ?></p>

<p>
  Vardas: <?php echo e($klientas['vardas'] . ' ' . $klientas['pavarde']); ?><br>
  El. paštas: <?php echo e($klientas['el_pastas']); ?>
</p>

<form method="post">
  Telefonas:<br><input type="text" name="tel_nr" value="<?php echo e($klientas['tel_nr']); ?>"><br><br>

  <b>Sparčiosios nuorodos</b> (rodomos virš kiekvieno puslapio):<br>

  1 nuoroda:<br>
  <select name="modelis1">
    <option value="0">-- nepasirinkta --</option>
    <?php foreach ($modeliai as $m) { ?>
      <option value="<?php echo $m['id']; ?>" <?php if ($m['id'] == $klientas['modelis1_id']) echo 'selected'; ?>>
        <?php echo e($m['marke'] . ' ' . $m['pavadinimas']); ?>
      </option>
    <?php } ?>
  </select><br>

  2 nuoroda:<br>
  <select name="modelis2">
    <option value="0">-- nepasirinkta --</option>
    <?php foreach ($modeliai as $m) { ?>
      <option value="<?php echo $m['id']; ?>" <?php if ($m['id'] == $klientas['modelis2_id']) echo 'selected'; ?>>
        <?php echo e($m['marke'] . ' ' . $m['pavadinimas']); ?>
      </option>
    <?php } ?>
  </select><br><br>

  <button type="submit">Išsaugoti</button>
</form>


