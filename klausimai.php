<?php
require 'db.php';


$role = role();
if ($role != 'klientas' && $role != 'pardavejas') {
    die('<p class="klaida">Šis puslapis skirtas klientams ir pardavėjams. <a href="prisijungimas.php">Prisijungti</a></p>');
}
$naudotojo_id = $_SESSION['id'];

$klaida = '';
$zinute = '';


if ($role == 'klientas' && isset($_POST['klausimas'])) {
    $klausimas = s($_POST['klausimas']);
    if (strlen($klausimas) < 5) {
        $klaida = 'Klausimas per trumpas.';
    } else {
        mysqli_query($conn, "INSERT INTO klausimas (klientas_id, klausimas) VALUES ($naudotojo_id, '$klausimas')");
        $zinute = 'Klausimas išsiųstas.';
    }
}


if ($role == 'pardavejas' && isset($_POST['atsakymas'])) {
    $atsakymas = s($_POST['atsakymas']);
    $klausimo_id = (int)$_POST['klausimo_id'];
    if ($atsakymas == '') {
        $klaida = 'Įveskite atsakymą.';
    } else {
        mysqli_query($conn, "UPDATE klausimas SET atsakymas = '$atsakymas', pardavejas_id = $naudotojo_id
                             WHERE id = $klausimo_id");
        $zinute = 'Atsakymas išsaugotas.';
    }
}


if ($role == 'klientas') {
    $klausimai = gauti_visus("SELECT * FROM klausimas WHERE klientas_id = $naudotojo_id ORDER BY id DESC");
} else {
    $klausimai = gauti_visus('SELECT * FROM klausimas ORDER BY id DESC');
}

require 'header.php';
?>

<h1>Klausimai</h1>
<p class="klaida"><?php echo $klaida; ?></p>
<p class="zinute"><?php echo $zinute; ?></p>

<?php if ($role == 'klientas') { ?>
  <form method="post">
    Jūsų klausimas:<br>
    <textarea name="klausimas" rows="3" cols="50" maxlength="255"></textarea><br>
    <button type="submit">Siųsti</button>
  </form>
<?php } ?>

<table>
  <tr><th>Klausimas</th><th>Atsakymas</th></tr>
  <?php foreach ($klausimai as $k) { ?>
    <tr>
      <td><?php echo e($k['klausimas']); ?></td>
      <td>
        <?php if ($k['atsakymas'] != null) { ?>
          <?php echo e($k['atsakymas']); ?>
        <?php } elseif ($role == 'pardavejas') { ?>
          <form method="post">
            <input type="hidden" name="klausimo_id" value="<?php echo $k['id']; ?>">
            <input type="text" name="atsakymas">
            <button type="submit">Atsakyti</button>
          </form>
        <?php } else { ?>
          Laukiama atsakymo
        <?php } ?>
      </td>
    </tr>
  <?php } ?>
</table>


