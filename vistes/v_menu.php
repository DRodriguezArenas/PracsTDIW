<!-- vistes/v_menu.php -->
<a href="index.php" class="logo">AUREA</a>

<nav class="menu-principal">
    <a href="index.php">Inici</a>
    <a href="index.php?accio=llistar-categories">Col·leccions</a>
    <a href="index.php#compromis">Compromís</a>
</nav>

<!-- Cercador de productes -->
<form class="cercador" method="get" action="index.php">
    <input type="hidden" name="accio" value="cerca">
    <input type="search" name="text" placeholder="Cerca una joia..." required>
</form>

<div class="menu-usuari">
    <button type="button" id="boto-usuari" title="El meu compte">
        <?php if ($imatgeUsuari != "") { ?>
            <img src="<?php echo $imatgeUsuari; ?>" alt="<?php echo $nomUsuari; ?>" class="avatar">
        <?php } else { ?>
            <img src="img/usuari.svg" alt="El meu compte">
        <?php } ?>
    </button>

    <ul id="desplegable">
        <?php if ($usuariIdentificat) { ?>
            <li class="salutacio">Hola, <?php echo $nomUsuari; ?></li>
            <li><a href="index.php?accio=perfil">El meu compte</a></li>
            <li><a href="index.php?accio=comandes">Les meves compres</a></li>
            <li><a href="index.php?accio=logout">Tancar sessió</a></li>
        <?php } else { ?>
            <li><a href="index.php?accio=login">Iniciar sessió</a></li>
        <?php } ?>
    </ul>
</div>
