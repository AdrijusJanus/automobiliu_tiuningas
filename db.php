<?php
// ===== NUSTATYMAI =====
$autorius = 'Adrijus Janušaitis';
$pavadinimas = 'Automobilių tiuningo informacinė sistema';


$conn = mysqli_connect('localhost', 'root', '', 'automobiliu_tiuningas');
mysqli_set_charset($conn, 'utf8mb4');


session_start();




function gauti_visus($sql)
{
    global $conn;
    $rezultatas = mysqli_query($conn, $sql);
    return mysqli_fetch_all($rezultatas, MYSQLI_ASSOC);
}


function gauti_viena($sql)
{
    global $conn;
    $rezultatas = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($rezultatas);
}


function s($tekstas)
{
    global $conn;
    if ($tekstas == null) {
        $tekstas = '';
    }
    return mysqli_real_escape_string($conn, trim($tekstas));
}


function role()
{
    if (isset($_SESSION['role'])) {
        return $_SESSION['role'];
    }
    return '';
}


function tik_rolei($role)
{
    if (role() != $role) {
        die('<p class="klaida">Neturite teisės matyti šio puslapio. <a href="prisijungimas.php">Prisijungti</a></p>');
    }
}


function e($tekstas)
{
    if ($tekstas == null) {
        $tekstas = '';
    }
    return htmlspecialchars($tekstas);
}
