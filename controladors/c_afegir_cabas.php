<?php
// controladors/c_afegir_cabas.php  (es crida amb FETCH)
// El cabàs es guarda a la sessió:
//   $_SESSION['cabas'][idTalla] = array(nom, talla, preu, imatge, quantitat)
include_once __DIR__ . "/../models/m_connectaBD.php";
include_once __DIR__ . "/../models/m_productes.php";

$idTalla   = filter_var($_GET['talla'] ?? "", FILTER_VALIDATE_INT);
$quantitat = filter_var($_GET['quantitat'] ?? "", FILTER_VALIDATE_INT, array("options" => array("min_range" => 1)));

if ($idTalla === false) {
    $missatge = "Has de triar una talla.";
} elseif ($quantitat === false) {
    $missatge = "La quantitat ha de ser un número més gran que 0.";
} else {
    $connexio = connectaBD();
    $talla = consultaTalla($connexio, $idTalla);

    // Quantes unitats d'aquesta talla tenim ja al cabàs
    $jaAlCabas = 0;
    if (isset($_SESSION['cabas'][$idTalla])) {
        $jaAlCabas = $_SESSION['cabas'][$idTalla]['quantitat'];
    }

    if (!$talla) {
        $missatge = "Aquest producte no existeix.";
    } elseif ($jaAlCabas + $quantitat > $talla['estoc']) {
        $missatge = "No hi ha prou estoc. En queden " . $talla['estoc'] . " i ja en tens " . $jaAlCabas . " al cabàs.";
    } elseif ($jaAlCabas > 0) {
        $_SESSION['cabas'][$idTalla]['quantitat'] = $jaAlCabas + $quantitat;
        $missatge = "Producte afegit al cabàs!";
    } else {
        $_SESSION['cabas'][$idTalla] = array(
            'nom'       => $talla['nom'],
            'talla'     => $talla['talla'],
            'preu'      => $talla['preu'],
            'imatge'    => $talla['imatge'],
            'quantitat' => $quantitat
        );
        $missatge = "Producte afegit al cabàs!";
    }
}

include __DIR__ . "/../vistes/v_missatge.php";
?>
