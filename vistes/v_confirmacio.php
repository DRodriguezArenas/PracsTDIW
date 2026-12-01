<!-- vistes/v_confirmacio.php -->
<div class="confirmacio">
    <?php if (!$comanda) { ?>
        <h2>No hi ha cap comanda recent</h2>
        <p class="centrat"><a href="index.php?accio=llistar-categories" class="boto">Veure col·leccions</a></p>
    <?php } else { ?>
        <p class="etiqueta">Comanda núm. <?php echo $comanda['id']; ?></p>
        <h2>Gràcies per la teva compra!</h2>
        <p class="confirmacio-text">La comanda s'ha fet correctament. Aquest és el resum del que has comprat:</p>

        <ul class="linies-comanda">
            <?php foreach ($linies as $linia) { ?>
                <li>
                    <img src="<?php echo $linia['imatge']; ?>" alt="<?php echo $linia['nom']; ?>">
                    <span class="linia-nom"><?php echo $linia['nom']; ?> <small>Talla <?php echo $linia['talla']; ?></small></span>
                    <span><?php echo $linia['quantitat']; ?> × <?php echo number_format($linia['preu_unitari'], 2, ',', '.'); ?> €</span>
                </li>
            <?php } ?>
        </ul>

        <p class="cabas-total">Total: <span><?php echo number_format($comanda['total'], 2, ',', '.'); ?> €</span></p>

        <p class="centrat">
            <a href="index.php?accio=comandes" class="boto boto-linia">Les meves compres</a>
            <a href="index.php" class="boto">Continuar comprant</a>
        </p>
    <?php } ?>
</div>
