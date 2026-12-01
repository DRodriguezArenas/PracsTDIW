<?php
// controladors/c_confirmacio.php
// Mostra el resum de la comanda que s'acaba de fer
include_once __DIR__ . "/../models/m_connectaBD.php";
include_once __DIR__ . "/../models/m_comandes.php";

$comanda = false;
$linies = array();

if (isset($_SESSION['ultima_comanda'])) {
    $connexio = connectaBD();
    $comanda = consultaComanda($connexio, $_SESSION['ultima_comanda'], $_SESSION['id_usuari']);
    $linies = consultaLiniesComanda($connexio, $_SESSION['ultima_comanda']);
}

include __DIR__ . "/../vistes/v_confirmacio.php";
?>
