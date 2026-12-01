<?php
// controladors/c_login.php
// S'inclou al principi de resource_login.php, ABANS de l'HTML,
// perquè si el login és correcte pugui redirigir amb header().
include_once __DIR__ . "/../models/m_connectaBD.php";
include_once __DIR__ . "/../models/m_usuaris.php";

$missatge = "";

if (isset($_POST['email'])) {
    $email = trim($_POST['email']);

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $missatge = "El correu electrònic no és vàlid.";
    } else {
        $connexio = connectaBD();
        $usuari = consultaUsuari($connexio, $email);

        // password_verify compara la contrasenya escrita amb la xifrada de la BD
        if ($usuari && password_verify($_POST['password'], $usuari['password'])) {
            $_SESSION['id_usuari']  = $usuari['id'];
            $_SESSION['nom_usuari'] = $usuari['nom'];
            $_SESSION['imatge_usuari'] = $usuari['imatge_perfil'];
            header("Location: index.php");     // anem a la portada ja identificats
            exit();
        } else {
            $missatge = "El correu o la contrasenya no són correctes.";
        }
    }
}
?>
