<!-- vistes/v_perfil.php -->
<!-- enctype="multipart/form-data" és obligatori per poder enviar fitxers -->
<form class="formulari formulari-perfil" method="post" action="index.php?accio=perfil" enctype="multipart/form-data">
    <h2>El meu compte</h2>

    <?php if ($missatge != "") { ?>
        <p class="avis"><?php echo $missatge; ?></p>
    <?php } ?>

    <div class="perfil-imatge">
        <?php if ($usuari['imatge_perfil'] != "") { ?>
            <img src="<?php echo $filesPublicPath . $usuari['imatge_perfil']; ?>" alt="<?php echo $usuari['nom']; ?>">
        <?php } else { ?>
            <img src="img/usuari.svg" alt="Sense imatge" class="sense-imatge">
        <?php } ?>
        <div>
            <label for="imatge">Imatge de perfil</label>
            <input type="file" id="imatge" name="imatge" accept="image/*">
            <small>JPG, PNG, GIF o WEBP · màxim 2 MB</small>
        </div>
    </div>

    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" value="<?php echo $usuari['nom']; ?>" required pattern="[A-Za-zÀ-ÿ ]+" title="Només lletres i espais">

    <label for="email">Correu electrònic</label>
    <input type="email" id="email" name="email" value="<?php echo $usuari['email']; ?>" required>

    <label for="password">Nova contrasenya <small>(deixa-ho en blanc per no canviar-la)</small></label>
    <input type="password" id="password" name="password" pattern="[A-Za-z0-9]+" title="Només lletres i números">

    <label for="adreca">Adreça</label>
    <input type="text" id="adreca" name="adreca" value="<?php echo $usuari['adreca']; ?>" required maxlength="30">

    <div class="dues-columnes">
        <div>
            <label for="poblacio">Població</label>
            <input type="text" id="poblacio" name="poblacio" value="<?php echo $usuari['poblacio']; ?>" required maxlength="30" pattern="[A-Za-zÀ-ÿ ]+" title="Només lletres i espais">
        </div>
        <div>
            <label for="cp">Codi postal</label>
            <input type="text" id="cp" name="cp" value="<?php echo $usuari['codi_postal']; ?>" required pattern="\d{5}" maxlength="5" title="5 dígits">
        </div>
    </div>

    <button type="submit" class="boto">Desar els canvis</button>
</form>
