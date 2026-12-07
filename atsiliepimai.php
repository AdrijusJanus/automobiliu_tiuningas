<?php
require 'db.php';


if (role() == '') {
    die('<p class="klaida">Prisijunkite. <a href="prisijungimas.php">Prisijungti</a></p>');
}

$klaida = '';
$zinute = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tekstas = s($_POST['tekstas']);
    $naudotojo_id = $_SESSION['id'];
    if (strlen($tekstas) < 5) {
        $klaida = 'Atsiliepimas per trumpas.';
    } else {
        mysqli_query($conn, "INSERT INTO atsiliepimas (naudotojas_id, tekstas, data)
                             VALUES ($naudotojo_id, '$tekstas', CURDATE())");
        $zinute = 'Atsiliepimas paskelbtas.';
    }
}

$atsiliepimai = gauti_visus('SELECT atsiliepimas.*, naudotojas.vardas FROM atsiliepimas
                             JOIN naudotojas ON naudotojas.id = atsiliepimas.naudotojas_id
                             ORDER BY atsiliepimas.id DESC');

require 'header.php';
?>

<h1>Atsiliepimai</h1>
<p class="klaida"><?php echo $klaida; ?></p>
<p class="zinute"><?php echo $zinute; ?></p>

<form method="post">
  Jūsų atsiliepimas:<br>
  <textarea name="tekstas" rows="3" cols="50" maxlength="255"></textarea><br>
  <button type="submit">Paskelbti</button>
</form>

<?php foreach ($atsiliepimai as $a) { ?>
  <p><b><?php echo e($a['vardas']); ?></b> (<?php echo $a['data']; ?>):<br><?php echo e($a['tekstas']); ?></p>
<?php } ?>


