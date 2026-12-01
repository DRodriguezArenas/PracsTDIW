<?php
// controladors/c_finalitzar_compra.php
// 1. Desa la comanda a la base de dades
// 2. Buida el cabàs
// 3. Redirigeix a la pàgina de confirmació
include_once __DIR__ . "/../models/m_connectaBD.php";
include_once __DIR__ . "/../models/m_comandes.php";
include_once __DIR__ . "/../models/m_productes.php";

// Només pot comprar un usuari que ha iniciat sessió
if (!isset($_SESSION['id_usuari'])) {
    header("Location: index.php?accio=login");
    exit();
}

// Si el cabàs és buit no hi ha res a comprar
if (!isset($_SESSION['cabas']) || count($_SESSION['cabas']) == 0) {
    header("Location: index.php?accio=cabas");
    exit();
}

// Total de la comanda
$total = 0;
foreach ($_SESSION['cabas'] as $linia) {
    $total = $total + $linia['preu'] * $linia['quantitat'];
}

$connexio = connectaBD();

// Desem la comanda i, després, una línia per cada producte del cabàs
$idComanda = insereixComanda($connexio, $_SESSION['id_usuari'], $total);

foreach ($_SESSION['cabas'] as $idTalla => $linia) {
    insereixLiniaComanda($connexio, $idComanda, $idTalla, $linia['quantitat'], $linia['preu']);
    restaEstoc($connexio, $idTalla, $linia['quantitat']);
}

// Buidem el cabàs i recordem quina comanda acabem de fer (per a la confirmació)
unset($_SESSION['cabas']);
$_SESSION['ultima_comanda'] = $idComanda;

header("Location: index.php?accio=confirmacio");
exit();
?>
