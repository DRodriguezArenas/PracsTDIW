<?php
// controladors/c_comandes.php
include_once __DIR__ . "/../models/m_connectaBD.php";
include_once __DIR__ . "/../models/m_comandes.php";

$connexio = connectaBD();
$comandes = consultaComandes($connexio, $_SESSION['id_usuari']);

// A cada comanda li afegim els seus productes
for ($i = 0; $i < count($comandes); $i++) {
    $comandes[$i]['linies'] = consultaLiniesComanda($connexio, $comandes[$i]['id']);
}

include __DIR__ . "/../vistes/v_comandes.php";
?>
