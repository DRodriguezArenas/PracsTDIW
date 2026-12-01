<?php
// controladors/c_logout.php
// Tanquem la sessió de l'usuari (el cabàs es manté)
unset($_SESSION['id_usuari']);
unset($_SESSION['nom_usuari']);
unset($_SESSION['imatge_usuari']);

header("Location: index.php");
exit();
?>
