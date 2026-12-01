<?php
// controladors/c_resum_cabas.php
// Calcula el nombre de productes i l'import total del cabàs (per a la capçalera)
$numProductes = 0;
$total = 0;

if (isset($_SESSION['cabas'])) {
    foreach ($_SESSION['cabas'] as $linia) {
        $numProductes = $numProductes + $linia['quantitat'];
        $total = $total + $linia['preu'] * $linia['quantitat'];
    }
}

include __DIR__ . "/../vistes/v_resum_cabas.php";
?>
