<?php
// controladors/c_menu.php
// Mira si l'usuari ha iniciat sessió per saber quines opcions mostrar.

$usuariIdentificat = isset($_SESSION['id_usuari']);
$nomUsuari = "";
$imatgeUsuari = "";

if ($usuariIdentificat) {
    $nomUsuari = $_SESSION['nom_usuari'];
    if (isset($_SESSION['imatge_usuari']) && $_SESSION['imatge_usuari'] != "") {
        $imatgeUsuari = $filesPublicPath . $_SESSION['imatge_usuari'];
    }
}

include __DIR__ . "/../vistes/v_menu.php";
?>
