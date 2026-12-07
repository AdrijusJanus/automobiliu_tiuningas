<?php
require 'db.php';
tik_rolei('mechanikas');

$mechaniko_id = $_SESSION['id'];
$zinute = '';


if (isset($_POST['pradeti'])) {
    $uzsakymo_id = (int)$_POST['pradeti'];
    mysqli_query($conn, "UPDATE uzsakymas SET busena = 'vykdomas', mechanikas_id = $mechaniko_id
                     WHERE id = $uzsakymo_id AND busena = 'pateiktas'");
    $zinute = 'Užsakymo Nr. ' . $uzsakymo_id . ' montavimas pradėtas.';
}


if (isset($_POST['baigti'])) {
    $uzsakymo_id = (int)$_POST['baigti'];
    mysqli_query($conn, "UPDATE uzsakymas SET busena = 'ivykdytas'
                     WHERE id = $uzsakymo_id AND busena = 'vykdomas' AND mechanikas_id = $mechaniko_id");
    $zinute = 'Užsakymas Nr. ' . $uzsakymo_id . ' įvykdytas.';
}

if (isset($_POST['grazinti'])) {
    $uzsakymo_id = (int)$_POST['grazinti'];
    mysqli_query($conn, "UPDATE uzsakymas SET busena = 'pateiktas'
                         WHERE id = $uzsakymo_id AND busena = 'ivykdytas' AND mechanikas_id = $mechaniko_id");
    $zinute = 'Užsakymas Nr. ' . $uzsakymo_id . ' grąžintas į būseną „pateiktas“.';
}

$uzsakymai = gauti_visus("SELECT uzsakymas.*, naudotojas.vardas, naudotojas.pavarde,
                                 marke.pavadinimas AS marke, modelis.pavadinimas AS modelis,
                                 (SELECT GROUP_CONCAT(preke.pavadinimas SEPARATOR ', ')
                                  FROM uzsakymo_preke JOIN preke ON preke.id = uzsakymo_preke.preke_id
                                  WHERE uzsakymo_preke.uzsakymas_id = uzsakymas.id) AS prekes
                          FROM uzsakymas
                          JOIN naudotojas ON naudotojas.id = uzsakymas.klientas_id
                          JOIN modelis ON modelis.id = uzsakymas.modelis_id
                          JOIN marke ON marke.id = modelis.marke_id
                          WHERE uzsakymas.busena != 'atsauktas'
                          ORDER BY uzsakymas.id DESC");

require 'header.php';
?>

<h1>Montavimo darbai</h1>
<p class="zinute"><?php echo $zinute; ?></p>

<table>
  <tr><th>Nr.</th><th>Data</th><th>Klientas</th><th>Automobilis</th><th>Prekės</th><th>Būsena</th><th></th></tr>
  <?php foreach ($uzsakymai as $u) { ?>
    <tr>
      <td><?php echo $u['id']; ?></td>
      <td><?php echo $u['data']; ?></td>
      <td><?php echo e($u['vardas'] . ' ' . $u['pavarde']); ?></td>
      <td><?php echo e($u['marke'] . ' ' . $u['modelis']); ?></td>
      <td><?php echo e($u['prekes']); ?></td>
      <td><?php echo $u['busena']; ?></td>
      <td>
        <form method="post">
          <?php if ($u['busena'] == 'pateiktas') { ?>
            <button type="submit" name="pradeti" value="<?php echo $u['id']; ?>">Pradėti montavimą</button>
          <?php } ?>
          <?php if ($u['busena'] == 'vykdomas' && $u['mechanikas_id'] == $mechaniko_id) { ?>
            <button type="submit" name="baigti" value="<?php echo $u['id']; ?>">Baigti</button>
          <?php } ?>
          <?php if ($u['busena'] == 'ivykdytas' && $u['mechanikas_id'] == $mechaniko_id) { ?>
            <button type="submit" name="grazinti" value="<?php echo $u['id']; ?>">Pabaigtas</button>
  <?php } ?>
</form>
      </td>
    </tr>
  <?php } ?>
</table>


