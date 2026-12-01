<?php
// controladors/c_cerca.php
include_once __DIR__ . "/../models/m_connectaBD.php";
include_once __DIR__ . "/../models/m_productes.php";

$text = trim($_GET['text'] ?? "");
$productes = array();

if ($text != "") {
    $connexio = connectaBD();
    $productes = cercaProductes($connexio, $text);
}

include __DIR__ . "/../vistes/v_cerca.php";
?>
