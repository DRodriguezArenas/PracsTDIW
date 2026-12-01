<?php
// controladors/c_perfil.php
// S'inclou al principi de resource_perfil.php (abans de l'HTML), així la
// capçalera ja mostra el nom i la imatge nous un cop desats.
include_once __DIR__ . "/../models/m_connectaBD.php";
include_once __DIR__ . "/../models/m_usuaris.php";

$missatge = "";
$connexio = connectaBD();
$idUsuari = $_SESSION['id_usuari'];

if (isset($_POST['email'])) {
    $nom      = trim($_POST['nom']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $adreca   = trim($_POST['adreca']);
    $poblacio = trim($_POST['poblacio']);
    $cp       = trim($_POST['cp']);

    // Mateixa validació al servidor que al registre
    $usuariAmbAquestCorreu = consultaUsuari($connexio, $email);

    if (filter_var($nom, FILTER_VALIDATE_REGEXP, array("options" => array("regexp" => "/^[A-Za-zÀ-ÿ ]+$/u"))) === false) {
        $missatge = "El nom només pot tenir lletres i espais.";
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $missatge = "El correu electrònic no és vàlid.";
    } elseif ($usuariAmbAquestCorreu && $usuariAmbAquestCorreu['id'] != $idUsuari) {
        $missatge = "Aquest correu ja el fa servir un altre usuari.";
    } elseif ($password != "" && filter_var($password, FILTER_VALIDATE_REGEXP, array("options" => array("regexp" => "/^[A-Za-z0-9]+$/"))) === false) {
        $missatge = "La contrasenya només pot tenir lletres i números.";
    } elseif ($adreca == "" || mb_strlen($adreca) > 30) {
        $missatge = "L'adreça ha de tenir entre 1 i 30 caràcters.";
    } elseif (filter_var($poblacio, FILTER_VALIDATE_REGEXP, array("options" => array("regexp" => "/^[A-Za-zÀ-ÿ ]{1,30}$/u"))) === false) {
        $missatge = "La població només pot tenir lletres i espais (màxim 30).";
    } elseif (filter_var($cp, FILTER_VALIDATE_REGEXP, array("options" => array("regexp" => "/^\d{5}$/"))) === false) {
        $missatge = "El codi postal ha de tenir 5 dígits.";
    } else {
        // 1. Dades del perfil
        actualitzaUsuari($connexio, $idUsuari, $nom, $email, $adreca, $poblacio, $cp);
        $_SESSION['nom_usuari'] = $nom;

        // 2. Contrasenya (només si n'ha escrit una de nova)
        if ($password != "") {
            actualitzaContrasenya($connexio, $idUsuari, password_hash($password, PASSWORD_DEFAULT));
        }

        $missatge = "Dades desades correctament.";

        // 3. Imatge de perfil (només si n'ha pujat una)
        //    error == 0 vol dir que el fitxer ha arribat bé; error == 4 vol dir que no n'ha triat cap
        if (isset($_FILES['imatge']) && $_FILES['imatge']['error'] != 4) {
            $extensio = strtolower(pathinfo($_FILES['imatge']['name'], PATHINFO_EXTENSION));

            if ($_FILES['imatge']['error'] != 0) {
                $missatge = "Dades desades, però la imatge no s'ha pogut pujar (potser és massa gran).";
            } elseif (!in_array($extensio, array("jpg", "jpeg", "png", "gif", "webp"))) {
                $missatge = "Dades desades, però la imatge ha de ser JPG, PNG, GIF o WEBP.";
            } elseif ($_FILES['imatge']['size'] > 2 * 1024 * 1024) {
                $missatge = "Dades desades, però la imatge no pot ocupar més de 2 MB.";
            } else {
                // Nom únic sense accents ni espais: usuari_ID_hora.extensio
                $nomFitxer = "usuari_" . $idUsuari . "_" . time() . "." . $extensio;

                if (move_uploaded_file($_FILES['imatge']['tmp_name'], $filesAbsolutePath . $nomFitxer)) {
                    // Esborrem la imatge antiga del disc
                    $usuari = consultaUsuariPerId($connexio, $idUsuari);
                    if ($usuari['imatge_perfil'] != "" && $usuari['imatge_perfil'] != $nomFitxer
                        && file_exists($filesAbsolutePath . $usuari['imatge_perfil'])) {
                        unlink($filesAbsolutePath . $usuari['imatge_perfil']);
                    }
                    // A la base de dades només desem el NOM del fitxer
                    actualitzaImatge($connexio, $idUsuari, $nomFitxer);
                    $_SESSION['imatge_usuari'] = $nomFitxer;
                } else {
                    $missatge = "Dades desades, però no s'ha pogut desar la imatge al servidor.";
                }
            }
        }
    }
}

// Dades actuals de l'usuari per omplir el formulari
$usuari = consultaUsuariPerId($connexio, $idUsuari);
?>
