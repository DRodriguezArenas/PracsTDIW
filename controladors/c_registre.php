<?php
// controladors/c_registre.php
include_once __DIR__ . "/../models/m_connectaBD.php";
include_once __DIR__ . "/../models/m_usuaris.php";

$missatge = "";

// Només si s'ha enviat el formulari
if (isset($_POST['email'])) {
    $nom      = trim($_POST['nom']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $adreca   = trim($_POST['adreca']);
    $poblacio = trim($_POST['poblacio']);
    $cp       = trim($_POST['cp']);

    // VALIDACIÓ AL SERVIDOR (no ens podem refiar de la del navegador)
    if (filter_var($nom, FILTER_VALIDATE_REGEXP, array("options" => array("regexp" => "/^[A-Za-zÀ-ÿ ]+$/u"))) === false) {
        $missatge = "El nom només pot tenir lletres i espais.";
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $missatge = "El correu electrònic no és vàlid.";
    } elseif (filter_var($password, FILTER_VALIDATE_REGEXP, array("options" => array("regexp" => "/^[A-Za-z0-9]+$/"))) === false) {
        $missatge = "La contrasenya només pot tenir lletres i números.";
    } elseif ($adreca == "" || mb_strlen($adreca) > 30) {
        $missatge = "L'adreça ha de tenir entre 1 i 30 caràcters.";
    } elseif (filter_var($poblacio, FILTER_VALIDATE_REGEXP, array("options" => array("regexp" => "/^[A-Za-zÀ-ÿ ]{1,30}$/u"))) === false) {
        $missatge = "La població només pot tenir lletres i espais (màxim 30).";
    } elseif (filter_var($cp, FILTER_VALIDATE_REGEXP, array("options" => array("regexp" => "/^\d{5}$/"))) === false) {
        $missatge = "El codi postal ha de tenir 5 dígits.";
    } else {
        // Dades correctes: les guardem
        $connexio = connectaBD();

        if (consultaUsuari($connexio, $email)) {
            $missatge = "Ja existeix un usuari amb aquest correu.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);   // contrasenya xifrada
            insereixUsuari($connexio, $nom, $email, $hash, $adreca, $poblacio, $cp);
            $missatge = "Usuari registrat correctament! Ja pots iniciar sessió.";
        }
    }
}

include __DIR__ . "/../vistes/v_registre.php";
?>
