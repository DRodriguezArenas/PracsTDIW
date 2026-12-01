<?php
// resource_comandes.php
// Cal haver iniciat sessió per veure aquesta pàgina
if (!isset($_SESSION['id_usuari'])) {
    header("Location: index.php?accio=login");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <title>Aurea - Les meves compres</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Montserrat:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="css/estils.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/funcions.js"></script>
</head>
<body>

<header>
    <?php require __DIR__ . '/controladors/c_menu.php'; ?>

    <!-- Cabàs visible a tot el web (s'actualitza amb FETCH en afegir productes) -->
    <a href="index.php?accio=cabas" id="resum-cabas">
        <?php require __DIR__ . '/controladors/c_resum_cabas.php'; ?>
    </a>
</header>

<main>
    <?php require __DIR__ . '/controladors/c_comandes.php'; ?>
</main>

<footer>
    <span class="peu-logo">AUREA</span>
    <span>Joieria ètica feta a mà</span>
    <span>© 2026 Aurea · Pràctica TDIW</span>
</footer>

</body>
</html>
