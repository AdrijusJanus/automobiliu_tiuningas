<?php
require 'db.php';
tik_rolei('pardavejas');

$kategorijos = gauti_visus('SELECT * FROM kategorija');
$modeliai = gauti_visus('SELECT * FROM modelis');

$klaida = '';
$zinute = '';


$id = 0;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
}
$preke = ['kategorija_id' => '', 'pavadinimas' => '', 'kaina' => '', 'kiekis' => '0',
          'nuotrauka' => '', 'galima_uzsakyti' => 0, 'pristatymo_dienos' => '', 'spalva' => '#000000'];
$tinkami_modeliai = [];

if ($id != 0) {
    $preke = gauti_viena("SELECT * FROM preke WHERE id = $id");
    foreach (gauti_visus("SELECT modelis_id FROM modelio_preke WHERE preke_id = $id") as $eilute) {
        $tinkami_modeliai[] = $eilute['modelis_id'];
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Paimamos reikšmės iš formos
    $preke['kategorija_id'] = $_POST['kategorija_id'];
    $preke['pavadinimas'] = trim($_POST['pavadinimas']);
    $preke['kaina'] = $_POST['kaina'];
    $preke['kiekis'] = $_POST['kiekis'];
    $preke['nuotrauka'] = $_POST['nuotrauka'];
    $preke['pristatymo_dienos'] = $_POST['pristatymo_dienos'];
    $preke['spalva'] = $_POST['spalva'];

    $preke['galima_uzsakyti'] = 0;
    if (isset($_POST['galima_uzsakyti'])) {
        $preke['galima_uzsakyti'] = 1;
    }

    $tinkami_modeliai = [];
    if (isset($_POST['modeliai'])) {
        $tinkami_modeliai = $_POST['modeliai'];
    }

    // Tikrinimas
    if ($preke['kategorija_id'] == '') {
        $klaida = 'Pasirinkite kategoriją.';
    } elseif ($preke['pavadinimas'] == '') {
        $klaida = 'Įveskite pavadinimą.';
    } elseif (!is_numeric($preke['kaina']) || $preke['kaina'] <= 0) {
        $klaida = 'Kaina turi būti teigiamas skaičius (pvz., 199.99).';
    } elseif (!is_numeric($preke['kiekis']) || $preke['kiekis'] < 0) {
        $klaida = 'Kiekis negali būti neigiamas.';
    } elseif ($preke['galima_uzsakyti'] && $preke['pristatymo_dienos'] == '') {
        $klaida = 'Nurodykite pristatymo dienų skaičių.';
    } elseif (count($tinkami_modeliai) == 0) {
        $klaida = 'Pažymėkite bent vieną modelį.';
    } else {
    
        $kategorija_id = (int)$preke['kategorija_id'];
        $pavadinimas = s($preke['pavadinimas']);
        $kaina = (float)$preke['kaina'];
        $kiekis = (int)$preke['kiekis'];
        $nuotrauka = s($preke['nuotrauka']);
        $galima = $preke['galima_uzsakyti'];
        $spalva = s($preke['spalva']);
        $pardavejas_id = $_SESSION['id'];


        if ($preke['pristatymo_dienos'] == '') {
            $dienos = 'NULL';
        } else {
            $dienos = (int)$preke['pristatymo_dienos'];
        }

        if ($id == 0) {
            
            mysqli_query($conn, "INSERT INTO preke (kategorija_id, pavadinimas, kaina, kiekis, nuotrauka,
                                 galima_uzsakyti, pristatymo_dienos, pardavejas_id, spalva)
                                 VALUES ($kategorija_id, '$pavadinimas', $kaina, $kiekis, '$nuotrauka',
                                 $galima, $dienos, $pardavejas_id, '$spalva')");
            $id = mysqli_insert_id($conn);
        } else {
            
            mysqli_query($conn, "UPDATE preke SET kategorija_id = $kategorija_id, pavadinimas = '$pavadinimas',
                                 kaina = $kaina, kiekis = $kiekis, nuotrauka = '$nuotrauka',
                                 galima_uzsakyti = $galima, pristatymo_dienos = $dienos, spalva = '$spalva'
                                 WHERE id = $id");
        }

        mysqli_query($conn, "DELETE FROM modelio_preke WHERE preke_id = $id");
        foreach ($tinkami_modeliai as $modelio_id) {
            $modelio_id = (int)$modelio_id;
            mysqli_query($conn, "INSERT INTO modelio_preke (modelis_id, preke_id) VALUES ($modelio_id, $id)");
        }

        $zinute = 'Prekė išsaugota.';
    }
}

require 'header.php';
?>

<h1>Prekė</h1>
<p class="klaida"><?php echo $klaida; ?></p>
<p class="zinute"><?php echo $zinute; ?></p>

<form method="post">
  Kategorija:<br>
  <select name="kategorija_id">
    <option value="">-- pasirinkite --</option>
    <?php foreach ($kategorijos as $k) { ?>
      <option value="<?php echo $k['id']; ?>" <?php if ($k['id'] == $preke['kategorija_id']) echo 'selected'; ?>>
        <?php echo e($k['pavadinimas']); ?>
      </option>
    <?php } ?>
  </select><br>

  Pavadinimas:<br><input type="text" name="pavadinimas" value="<?php echo e($preke['pavadinimas']); ?>"><br>
  Kaina (€):<br><input type="text" name="kaina" value="<?php echo e($preke['kaina']); ?>"><br>
  Kiekis sandėlyje:<br><input type="text" name="kiekis" value="<?php echo e($preke['kiekis']); ?>"><br>
  Nuotraukos kelias (pvz., img/ratlankiai.jpg):<br><input type="text" name="nuotrauka" value="<?php echo e($preke['nuotrauka']); ?>"><br>
  <input type="checkbox" name="galima_uzsakyti" <?php if ($preke['galima_uzsakyti']) echo 'checked'; ?>> Galima užsakyti<br>
  Pristatymo dienos:<br><input type="text" name="pristatymo_dienos" value="<?php echo e($preke['pristatymo_dienos']); ?>"><br>
  Spalva automobilio vaizde:<br><input type="color" name="spalva" value="<?php echo e($preke['spalva']); ?>"><br>

  <p>Tinka modeliams:</p>
  <?php foreach ($modeliai as $m) { ?>
    <input type="checkbox" name="modeliai[]" value="<?php echo $m['id']; ?>"
      <?php if (in_array($m['id'], $tinkami_modeliai)) echo 'checked'; ?>>
    <?php echo e($m['pavadinimas']); ?><br>
  <?php } ?>

  <br><button type="submit">Išsaugoti</button>
  <a href="prekes.php">Atgal į sąrašą</a>
</form>


