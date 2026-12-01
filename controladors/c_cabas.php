<?php
// controladors/c_cabas.php
// Pàgina del cabàs: totes les línies i el total
$linies = array();
$total = 0;

if (isset($_SESSION['cabas'])) {
    $linies = $_SESSION['cabas'];
    foreach ($linies as $linia) {
        $total = $total + $linia['preu'] * $linia['quantitat'];
    }
}

// Missatge d'error de "modificar quantitat" (es mostra una sola vegada)
$missatge = "";
if (isset($_SESSION['missatge_cabas'])) {
    $missatge = $_SESSION['missatge_cabas'];
    unset($_SESSION['missatge_cabas']);
}

$usuariIdentificat = isset($_SESSION['id_usuari']);

include __DIR__ . "/../vistes/v_cabas.php";
?>
