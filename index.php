<?php
// index.php
// ENCAMINADOR (router): totes les peticions passen per aquí.

session_start();      // UNA vegada, abans de res: fa disponible $_SESSION a tot el web

$accio = $_GET['accio'] ?? null;

switch ($accio) {
    case 'llistar-categories':
        include __DIR__ . '/resource_llistar_categories.php';
        break;
    case 'productes-categoria':                          // FETCH
        include __DIR__ . '/resource_productes_categoria.php';
        break;
    case 'detall-producte':                              // FETCH
        include __DIR__ . '/resource_detall_producte.php';
        break;
    case 'registre':
        include __DIR__ . '/resource_registre.php';
        break;
    case 'login':
        include __DIR__ . '/resource_login.php';
        break;
    case 'logout':
        include __DIR__ . '/resource_logout.php';
        break;
    case 'afegir-cabas':                                 // FETCH
        include __DIR__ . '/resource_afegir_cabas.php';
        break;
    case 'resum-cabas':                                  // FETCH
        include __DIR__ . '/resource_resum_cabas.php';
        break;
    case 'cabas':
        include __DIR__ . '/resource_cabas.php';
        break;
    case 'buidar-cabas':
        include __DIR__ . '/resource_buidar_cabas.php';
        break;
    default:
        include __DIR__ . '/resource_portada.php';
        break;
}
