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

include __DIR__ . "/../vistes/v_cabas.php";
?>
