<?php
// resource_login.php
// El controlador va al principi, abans de cap HTML, perquè si el login és
// correcte ha de poder redirigir a la portada amb header().
require __DIR__ . '/controladors/c_login.php';
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <title>Aurea - Entra</title>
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
    <form class="formulari" method="post" action="index.php?accio=login">
        <h2>Iniciar sessió</h2>

        <?php if ($missatge != "") { ?>
            <p class="avis"><?php echo $missatge; ?></p>
        <?php } ?>

        <label for="email">Correu electrònic</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Contrasenya</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" class="boto">Entrar</button>

        <p class="formulari-peu">No tens compte? <a href="index.php?accio=registre">Registra't</a></p>
    </form>
</main>

<footer>
    <span class="peu-logo">AUREA</span>
    <span>Joieria ètica feta a mà</span>
    <span>© 2026 Aurea · Pràctica TDIW</span>
</footer>

</body>
</html>
