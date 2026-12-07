<?php
require 'db.php';
tik_rolei('klientas');

$markes = gauti_visus('SELECT * FROM marke ORDER BY pavadinimas');

// Jei paspausta ant markės, parodomi jos modeliai
$modeliai = [];
if (isset($_GET['marke'])) {
    $marke_id = (int)$_GET['marke'];
    $modeliai = gauti_visus("SELECT * FROM modelis WHERE marke_id = $marke_id");
}

require 'header.php';
?>

<h1>Pasirinkite markę</h1>
<?php foreach ($markes as $marke) { ?>
  <a href="markes.php?marke=<?php echo $marke['id']; ?>"><?php echo e($marke['pavadinimas']); ?></a> |
<?php } ?>

<?php if (isset($_GET['marke'])) { ?>
  <h2>Modeliai</h2>
  <table>
    <tr><th>Modelis</th><th>Kėbulas</th><th>Metai</th><th></th></tr>
    <?php foreach ($modeliai as $modelis) { ?>
      <tr>
        <td><?php echo e($modelis['pavadinimas']); ?></td>
        <td><?php echo e($modelis['kebulas']); ?></td>
        <td><?php echo $modelis['metai_nuo']; ?> – <?php echo $modelis['metai_iki']; ?></td>
        <td><a href="tiuningas.php?modelis=<?php echo $modelis['id']; ?>">Tiuninguoti</a></td>
      </tr>
    <?php } ?>
  </table>
<?php } ?>


