<?php
// models/m_usuaris.php

// Busca un usuari pel seu correu (retorna false si no existeix)
function consultaUsuari($connexio, $email){
    $sql = 'SELECT id, nom, email, password, imatge_perfil FROM usuari WHERE email = $1';
    $consulta = pg_query_params($connexio, $sql, array($email)) or die("Error sql");
    return pg_fetch_assoc($consulta);
}

// Totes les dades d'un usuari a partir del seu id (per al perfil)
function consultaUsuariPerId($connexio, $idUsuari){
    $sql = 'SELECT id, nom, email, password, adreca, poblacio, codi_postal, imatge_perfil
            FROM usuari WHERE id = $1';
    $consulta = pg_query_params($connexio, $sql, array($idUsuari)) or die("Error sql");
    return pg_fetch_assoc($consulta);
}

// Guarda un usuari nou (la contrasenya ja arriba xifrada)
function insereixUsuari($connexio, $nom, $email, $hash, $adreca, $poblacio, $cp){
    $sql = 'INSERT INTO usuari (nom, email, password, adreca, poblacio, codi_postal)
            VALUES ($1, $2, $3, $4, $5, $6)';
    pg_query_params($connexio, $sql, array($nom, $email, $hash, $adreca, $poblacio, $cp)) or die("Error sql");
}

// Actualitza les dades del perfil
function actualitzaUsuari($connexio, $idUsuari, $nom, $email, $adreca, $poblacio, $cp){
    $sql = 'UPDATE usuari SET nom = $1, email = $2, adreca = $3, poblacio = $4, codi_postal = $5
            WHERE id = $6';
    pg_query_params($connexio, $sql, array($nom, $email, $adreca, $poblacio, $cp, $idUsuari)) or die("Error sql");
}

// Canvia la contrasenya (ja arriba xifrada)
function actualitzaContrasenya($connexio, $idUsuari, $hash){
    $sql = 'UPDATE usuari SET password = $1 WHERE id = $2';
    pg_query_params($connexio, $sql, array($hash, $idUsuari)) or die("Error sql");
}

// Desa el NOM del fitxer de la imatge de perfil (no la ruta sencera)
function actualitzaImatge($connexio, $idUsuari, $nomFitxer){
    $sql = 'UPDATE usuari SET imatge_perfil = $1 WHERE id = $2';
    pg_query_params($connexio, $sql, array($nomFitxer, $idUsuari)) or die("Error sql");
}
?>
