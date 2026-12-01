<!-- vistes/v_registre.php -->
<form class="formulari" method="post" action="index.php?accio=registre">
    <h2>Crea el teu compte</h2>

    <?php if ($missatge != "") { ?>
        <p class="avis"><?php echo $missatge; ?></p>
    <?php } ?>

    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" required pattern="[A-Za-zÀ-ÿ ]+" title="Només lletres i espais">

    <label for="email">Correu electrònic</label>
    <input type="email" id="email" name="email" required title="Ha de ser un correu electrònic vàlid">

    <label for="password">Contrasenya</label>
    <input type="password" id="password" name="password" required pattern="[A-Za-z0-9]+" title="Només lletres i números">

    <label for="adreca">Adreça</label>
    <input type="text" id="adreca" name="adreca" required maxlength="30" title="Màxim 30 caràcters">

    <label for="poblacio">Població</label>
    <input type="text" id="poblacio" name="poblacio" required maxlength="30" pattern="[A-Za-zÀ-ÿ ]+" title="Només lletres i espais (màxim 30)">

    <label for="cp">Codi postal</label>
    <input type="text" id="cp" name="cp" required pattern="\d{5}" maxlength="5" title="5 dígits">

    <button type="submit" class="boto">Registrar-se</button>

    <p class="formulari-peu">Ja tens compte? <a href="index.php?accio=login">Inicia sessió</a></p>
</form>
