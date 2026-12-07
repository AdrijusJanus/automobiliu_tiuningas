<?php
require 'db.php';
tik_rolei('klientas');


$modelio_id = 0;
if (isset($_GET['modelis'])) {
    $modelio_id = (int)$_GET['modelis'];
}
$modelis = gauti_viena("SELECT modelis.*, marke.pavadinimas AS marke
                        FROM modelis JOIN marke ON marke.id = modelis.marke_id
                        WHERE modelis.id = $modelio_id");
if (!$modelis) {
    die('Modelis nerastas. <a href="markes.php">Atgal</a>');
}


$prekes = gauti_visus("SELECT preke.*, kategorija.pavadinimas AS kategorija, kategorija.dalis
                       FROM preke
                       JOIN modelio_preke ON modelio_preke.preke_id = preke.id
                       JOIN kategorija ON kategorija.id = preke.kategorija_id
                       WHERE modelio_preke.modelis_id = $modelio_id
                       ORDER BY kategorija.id, preke.kaina");


$grupes = [];
foreach ($prekes as $preke) {
    $grupes[$preke['kategorija']][] = $preke;
}

$pasirinkta = [];
if (isset($_POST['pasirinkta'])) {
    $pasirinkta = $_POST['pasirinkta'];
}

// Automobilio vaizdas be tiuningo
$kebulo_spalva = '#8A939B';
$ratu_spalva = '#9AA0A6';
$langu_spalva = '#9DB4C6';
$spoileris = false;
$spoilerio_spalva = '#1D1F22';
$nuleidimas = 0;

$klaida = '';
$zinute = '';
$pasirinktos_prekes = [];
$suma = 0;


foreach ($prekes as $preke) {
    $kategorijos_id = $preke['kategorija_id'];
    if (isset($pasirinkta[$kategorijos_id]) && $pasirinkta[$kategorijos_id] == $preke['id']) {
        $pasirinktos_prekes[] = $preke;
        $suma = $suma + $preke['kaina'];

        if ($preke['kiekis'] == 0 && $preke['galima_uzsakyti'] == 0) {
            $klaida = 'Prekė „' . $preke['pavadinimas'] . '“ neprieinama.';
        }

        // Pagal kategorijos dalį pakeičiama atitinkama automobilio vaizdo dalis
        if ($preke['dalis'] == 'kebulas') {
            $kebulo_spalva = $preke['spalva'];
        }
        if ($preke['dalis'] == 'ratai') {
            $ratu_spalva = $preke['spalva'];
        }
        if ($preke['dalis'] == 'langai') {
            $langu_spalva = $preke['spalva'];
        }
        if ($preke['dalis'] == 'spoileris') {
            $spoileris = true;
            $spoilerio_spalva = $preke['spalva'];
        }
        if ($preke['dalis'] == 'pakaba') {
            $nuleidimas = 10;
        }
    }
}


if (isset($_POST['uzsakyti'])) {
    if (count($pasirinktos_prekes) == 0) {
        $klaida = 'Pasirinkite bent vieną prekę.';
    } elseif ($klaida == '') {
        $klientas_id = $_SESSION['id'];
        mysqli_query($conn, "INSERT INTO uzsakymas (klientas_id, modelis_id, data, busena, suma)
                             VALUES ($klientas_id, $modelio_id, CURDATE(), 'pateiktas', $suma)");
        $uzsakymo_id = mysqli_insert_id($conn);

        foreach ($pasirinktos_prekes as $preke) {
            $preke_id = $preke['id'];
            $kaina = $preke['kaina'];
            mysqli_query($conn, "INSERT INTO uzsakymo_preke (uzsakymas_id, preke_id, kiekis, kaina)
                                 VALUES ($uzsakymo_id, $preke_id, 1, $kaina)");
        }

        $zinute = 'Užsakymas Nr. ' . $uzsakymo_id . ' pateiktas. Suma: ' . $suma . ' €';
    }
}

require 'header.php';
?>

<h1><?php echo e($modelis['marke'] . ' ' . $modelis['pavadinimas']); ?></h1>
<p class="klaida"><?php echo $klaida; ?></p>
<p class="zinute"><?php echo $zinute; ?></p>

<h2>Kaip atrodys automobilis</h2>
<?php require 'automobilio_vaizdas.php'; ?>
<p><b>Bendra kaina: <?php echo $suma; ?> €</b></p>

<h2>Prekės, tinkančios šiam modeliui</h2>
<p>Pasirinkus prekę, automobilio vaizdas viršuje iškart pasikeičia.</p>

<form method="post">
  <?php foreach ($grupes as $kategorijos_pavadinimas => $kategorijos_prekes) { ?>
    <?php $kategorijos_id = $kategorijos_prekes[0]['kategorija_id']; ?>
    <div class="kategorija">
      <b><?php echo e($kategorijos_pavadinimas); ?></b><br>

      <input type="radio" name="pasirinkta[<?php echo $kategorijos_id; ?>]" value="0" onchange="this.form.submit()"
        <?php if (!isset($pasirinkta[$kategorijos_id]) || $pasirinkta[$kategorijos_id] == 0) echo 'checked'; ?>>
      Be pakeitimų<br>

      <?php foreach ($kategorijos_prekes as $preke) { ?>
        <input type="radio" name="pasirinkta[<?php echo $kategorijos_id; ?>]" value="<?php echo $preke['id']; ?>"
          onchange="this.form.submit()"
          <?php if (isset($pasirinkta[$kategorijos_id]) && $pasirinkta[$kategorijos_id] == $preke['id']) echo 'checked'; ?>
          <?php if ($preke['kiekis'] == 0 && $preke['galima_uzsakyti'] == 0) echo 'disabled'; ?>>
        <?php echo e($preke['pavadinimas']); ?> - <?php echo $preke['kaina']; ?> € –
        <?php
        if ($preke['kiekis'] > 0) {
            echo 'yra sandėlyje (' . $preke['kiekis'] . ' vnt.)';
        } elseif ($preke['galima_uzsakyti'] == 1) {
            echo 'galima užsakyti, pristatymas per ' . $preke['pristatymo_dienos'] . ' d.';
        } else {
            echo 'neprieinama';
        }
        ?>
        <br>
      <?php } ?>
    </div>
  <?php } ?>

  <button type="submit" name="uzsakyti">Pateikti užsakymą</button>
</form>

