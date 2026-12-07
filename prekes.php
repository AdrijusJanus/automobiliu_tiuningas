<?php
require 'db.php';
tik_rolei('pardavejas');

$prekes = gauti_visus('SELECT * FROM preke ORDER BY pavadinimas');

require 'header.php';
?>

<h1>Prekės</h1>
<p><a href="preke_forma.php">+ Nauja prekė</a></p>

<table>
  <tr><th>Pavadinimas</th><th>Kaina</th><th>Kiekis</th><th>Galima užsakyti</th><th></th></tr>
  <?php foreach ($prekes as $p) { ?>
    <tr>
      <td><?php echo e($p['pavadinimas']); ?></td>
      <td><?php echo $p['kaina']; ?> €</td>
      <td><?php echo $p['kiekis']; ?></td>
      <td><?php if ($p['galima_uzsakyti']) { echo 'Taip, per ' . $p['pristatymo_dienos'] . ' d.'; } else { echo 'Ne'; } ?></td>
      <td><a href="preke_forma.php?id=<?php echo $p['id']; ?>">Redaguoti</a></td>
    </tr>
  <?php } ?>
</table>


