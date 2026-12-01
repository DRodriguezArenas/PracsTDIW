<!-- vistes/v_comandes.php -->
<div class="comandes">
    <h2>Les meves compres</h2>

    <?php if (count($comandes) == 0) { ?>
        <p class="cabas-buit">Encara no has fet cap compra.</p>
    <?php } ?>

    <?php foreach ($comandes as $comanda) { ?>
        <div class="comanda">
            <div class="comanda-capcalera">
                <span>Comanda núm. <?php echo $comanda['id']; ?></span>
                <span><?php echo date("d/m/Y H:i", strtotime($comanda['data'])); ?></span>
            </div>

            <ul class="linies-comanda">
                <?php foreach ($comanda['linies'] as $linia) { ?>
                    <li>
                        <img src="<?php echo $linia['imatge']; ?>" alt="<?php echo $linia['nom']; ?>">
                        <span class="linia-nom"><?php echo $linia['nom']; ?> <small>Talla <?php echo $linia['talla']; ?></small></span>
                        <span><?php echo $linia['quantitat']; ?> × <?php echo number_format($linia['preu_unitari'], 2, ',', '.'); ?> €</span>
                    </li>
                <?php } ?>
            </ul>

            <p class="comanda-total">Total: <span><?php echo number_format($comanda['total'], 2, ',', '.'); ?> €</span></p>
        </div>
    <?php } ?>
</div>
