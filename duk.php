<?php
require 'db.php';
tik_rolei('klientas');

$duk = gauti_visus('SELECT * FROM duk ORDER BY eiles_nr');

require 'header.php';
?>

<h1>DUK</h1>
<?php foreach ($duk as $d) { ?>
  <p><b><?php echo e($d['klausimas']); ?></b><br><?php echo e($d['atsakymas']); ?></p>
<?php } ?>


