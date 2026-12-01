<?php
// index.php
// ENCAMINADOR (router): totes les peticions passen per aquí.

session_start();      // UNA vegada, abans de res: fa disponible $_SESSION a tot el web

// Imatges de perfil pujades pels usuaris
$filesAbsolutePath = __DIR__ . '/uploadedFiles/';   // ruta al disc del servidor (privada): per desar-les
$filesPublicPath   = 'uploadedFiles/';              // ruta per al navegador (pública): per mostrar-les

$accio = $_GET['accio'] ?? null;

switch ($accio) {
    // ---- Productes ----
    case 'llistar-categories':
        include __DIR__ . '/resource_llistar_categories.php';
        break;
    case 'productes-categoria':                          // FETCH
        include __DIR__ . '/resource_productes_categoria.php';
        break;
    case 'detall-producte':                              // FETCH
        include __DIR__ . '/resource_detall_producte.php';
        break;
    case 'cerca':
        include __DIR__ . '/resource_cerca.php';
        break;

    // ---- Usuaris ----
    case 'registre':
        include __DIR__ . '/resource_registre.php';
        break;
    case 'login':
        include __DIR__ . '/resource_login.php';
        break;
    case 'logout':
        include __DIR__ . '/resource_logout.php';
        break;
    case 'perfil':
        include __DIR__ . '/resource_perfil.php';
        break;
    case 'comandes':
        include __DIR__ . '/resource_comandes.php';
        break;

    // ---- Cabàs i compra ----
    case 'afegir-cabas':                                 // FETCH
        include __DIR__ . '/resource_afegir_cabas.php';
        break;
    case 'resum-cabas':                                  // FETCH
        include __DIR__ . '/resource_resum_cabas.php';
        break;
    case 'cabas':
        include __DIR__ . '/resource_cabas.php';
        break;
    case 'modificar-cabas':
        include __DIR__ . '/resource_modificar_cabas.php';
        break;
    case 'eliminar-cabas':
        include __DIR__ . '/resource_eliminar_cabas.php';
        break;
    case 'buidar-cabas':
        include __DIR__ . '/resource_buidar_cabas.php';
        break;
    case 'finalitzar-compra':
        include __DIR__ . '/resource_finalitzar_compra.php';
        break;
    case 'confirmacio':
        include __DIR__ . '/resource_confirmacio.php';
        break;

    default:
        include __DIR__ . '/resource_portada.php';
        break;
}
