<?php
// controladors/c_modificar_cabas.php
// Canvia la quantitat d'un producte del cabàs i torna a la pàgina del cabàs
include_once __DIR__ . "/../models/m_connectaBD.php";
include_once __DIR__ . "/../models/m_productes.php";

$idTalla   = filter_var($_GET['talla'] ?? "", FILTER_VALIDATE_INT);
$quantitat = filter_var($_GET['quantitat'] ?? "", FILTER_VALIDATE_INT, array("options" => array("min_range" => 1)));

if ($idTalla === false || !isset($_SESSION['cabas'][$idTalla])) {
    $_SESSION['missatge_cabas'] = "Aquest producte no és al cabàs.";
} elseif ($quantitat === false) {
    $_SESSION['missatge_cabas'] = "La quantitat ha de ser un número més gran que 0.";
} else {
    $connexio = connectaBD();
    $talla = consultaTalla($connexio, $idTalla);

    if ($quantitat > $talla['estoc']) {
        $_SESSION['missatge_cabas'] = "No hi ha prou estoc. En queden " . $talla['estoc'] . ".";
    } else {
        $_SESSION['cabas'][$idTalla]['quantitat'] = $quantitat;
    }
}

header("Location: index.php?accio=cabas");
exit();
?>
