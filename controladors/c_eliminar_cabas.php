<?php
// controladors/c_eliminar_cabas.php
// Treu un producte del cabàs i torna a la pàgina del cabàs
if (isset($_GET['talla'])) {
    unset($_SESSION['cabas'][$_GET['talla']]);
}

header("Location: index.php?accio=cabas");
exit();
?>
