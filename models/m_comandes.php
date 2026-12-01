<?php
// models/m_comandes.php

// Crea una comanda i retorna el seu id (RETURNING id ens dona l'id que ha generat SERIAL)
function insereixComanda($connexio, $idUsuari, $total){
    $sql = 'INSERT INTO comanda (id_usuari, total) VALUES ($1, $2) RETURNING id';
    $consulta = pg_query_params($connexio, $sql, array($idUsuari, $total)) or die("Error sql");
    $fila = pg_fetch_assoc($consulta);
    return $fila['id'];
}

// Afegeix una línia (un producte/talla) a una comanda
function insereixLiniaComanda($connexio, $idComanda, $idTalla, $quantitat, $preu){
    $sql = 'INSERT INTO linia_comanda (id_comanda, id_talla, quantitat, preu_unitari)
            VALUES ($1, $2, $3, $4)';
    pg_query_params($connexio, $sql, array($idComanda, $idTalla, $quantitat, $preu)) or die("Error sql");
}

// Totes les comandes d'un usuari, de la més nova a la més antiga
function consultaComandes($connexio, $idUsuari){
    $sql = 'SELECT id, data, total FROM comanda WHERE id_usuari = $1 ORDER BY data DESC';
    $consulta = pg_query_params($connexio, $sql, array($idUsuari)) or die("Error sql");
    return pg_fetch_all($consulta);
}

// Una comanda concreta (només si és d'aquest usuari)
function consultaComanda($connexio, $idComanda, $idUsuari){
    $sql = 'SELECT id, data, total FROM comanda WHERE id = $1 AND id_usuari = $2';
    $consulta = pg_query_params($connexio, $sql, array($idComanda, $idUsuari)) or die("Error sql");
    return pg_fetch_assoc($consulta);
}

// Els productes d'una comanda
function consultaLiniesComanda($connexio, $idComanda){
    $sql = 'SELECT producte.nom, producte.imatge, talla.talla,
                   linia_comanda.quantitat, linia_comanda.preu_unitari
            FROM linia_comanda
            JOIN talla ON talla.id = linia_comanda.id_talla
            JOIN producte ON producte.id = talla.id_producte
            WHERE linia_comanda.id_comanda = $1';
    $consulta = pg_query_params($connexio, $sql, array($idComanda)) or die("Error sql");
    return pg_fetch_all($consulta);
}
?>
