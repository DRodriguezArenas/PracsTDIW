<?php
// controladors/c_menu.php
// Mira si l'usuari ha iniciat sessió per saber quines opcions mostrar.

$usuariIdentificat = isset($_SESSION['id_usuari']);
$nomUsuari = "";
if ($usuariIdentificat) {
    $nomUsuari = $_SESSION['nom_usuari'];
}

include __DIR__ . "/../vistes/v_menu.php";
?>
