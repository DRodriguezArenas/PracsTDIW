<?php
// models/m_productes.php
// Consultes parametritzades: el $1 es substitueix pel valor de l'array (evita SQL injection).

// Tots els productes d'una categoria
function consultaProductes($connexio, $idCategoria){
    $sql = 'SELECT id, nom, preu, imatge, material
            FROM producte
            WHERE id_categoria = $1 AND actiu = TRUE
            ORDER BY nom';
    $consulta = pg_query_params($connexio, $sql, array($idCategoria)) or die("Error sql");
    return pg_fetch_all($consulta);
}

// Un sol producte (amb el nom de la seva categoria)
function consultaProducte($connexio, $idProducte){
    $sql = 'SELECT producte.id, producte.nom, producte.descripcio, producte.preu,
                   producte.material, producte.imatge, categoria.nom AS categoria
            FROM producte JOIN categoria ON categoria.id = producte.id_categoria
            WHERE producte.id = $1';
    $consulta = pg_query_params($connexio, $sql, array($idProducte)) or die("Error sql");
    return pg_fetch_assoc($consulta);     // una sola fila
}

// Les talles d'un producte
function consultaTalles($connexio, $idProducte){
    $sql = 'SELECT id, talla FROM talla WHERE id_producte = $1 ORDER BY id';
    $consulta = pg_query_params($connexio, $sql, array($idProducte)) or die("Error sql");
    return pg_fetch_all($consulta);
}

// Una talla concreta amb les dades del seu producte (per afegir-la al cabàs)
function consultaTalla($connexio, $idTalla){
    $sql = 'SELECT talla.id, talla.talla, talla.estoc, producte.nom, producte.preu, producte.imatge
            FROM talla JOIN producte ON producte.id = talla.id_producte
            WHERE talla.id = $1';
    $consulta = pg_query_params($connexio, $sql, array($idTalla)) or die("Error sql");
    return pg_fetch_assoc($consulta);
}

// Resta unitats de l'estoc d'una talla (quan es compra)
function restaEstoc($connexio, $idTalla, $quantitat){
    $sql = 'UPDATE talla SET estoc = estoc - $1 WHERE id = $2';
    pg_query_params($connexio, $sql, array($quantitat, $idTalla)) or die("Error sql");
}

// Cercador: productes on el nom o la descripció contenen el text
// (ILIKE és com LIKE però sense distingir majúscules i minúscules)
function cercaProductes($connexio, $text){
    $sql = 'SELECT id, nom, preu, imatge, material
            FROM producte
            WHERE actiu = TRUE AND (nom ILIKE $1 OR descripcio ILIKE $1)
            ORDER BY nom';
    $consulta = pg_query_params($connexio, $sql, array("%" . $text . "%")) or die("Error sql");
    return pg_fetch_all($consulta);
}
?>
