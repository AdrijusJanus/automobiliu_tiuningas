<?php
require 'db.php';
tik_rolei('klientas');

$zinute = '';


$klientas_id = $_SESSION['id'];

if (isset($_POST['atsaukti'])) {
    $uzsakymo_id = (int)$_POST['atsaukti'];
    mysqli_query($conn, "UPDATE uzsakymas SET busena = 'atsauktas'
                         WHERE id = $uzsakymo_id AND klientas_id = $klientas_id AND busena = 'pateiktas'");
    $zinute = 'Užsakymas atšauktas.';
}

$uzsakymai = gauti_visus("SELECT * FROM uzsakymas WHERE klientas_id = $klientas_id ORDER BY id DESC");

require 'header.php';
?>

<h1>Mano užsakymai</h1>
<p class="zinute"><?php echo $zinute; ?></p>

<table>
  <tr><th>Nr.</th><th>Data</th><th>Suma</th><th>Būsena</th><th></th></tr>
  <?php foreach ($uzsakymai as $u) { ?>
    <tr>
      <td><?php echo $u['id']; ?></td>
      <td><?php echo $u['data']; ?></td>
      <td><?php echo $u['suma']; ?> €</td>
      <td><?php echo $u['busena']; ?></td>
      <td>
        <?php if ($u['busena'] == 'pateiktas') { ?>
          <form method="post">
            <button type="submit" name="atsaukti" value="<?php echo $u['id']; ?>">Atšaukti</button>
          </form>
        <?php } ?>
      </td>
    </tr>
  <?php } ?>
</table>


