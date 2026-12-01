<!-- vistes/v_cabas.php -->
<div class="cabas">
    <h2>El teu cabàs</h2>

    <?php if ($missatge != "") { ?>
        <p class="avis"><?php echo $missatge; ?></p>
    <?php } ?>

    <?php if (count($linies) == 0) { ?>
        <p class="cabas-buit">El teu cabàs està buit.</p>
        <p class="centrat"><a href="index.php?accio=llistar-categories" class="boto">Veure col·leccions</a></p>
    <?php } else { ?>
        <table>
            <tr>
                <th colspan="2">Producte</th>
                <th>Preu</th>
                <th>Quantitat</th>
                <th>Import</th>
                <th></th>
            </tr>
            <?php foreach ($linies as $idTalla => $linia) { ?>
                <tr>
                    <td><img src="<?php echo $linia['imatge']; ?>" alt="<?php echo $linia['nom']; ?>"></td>
                    <td>
                        <?php echo $linia['nom']; ?>
                        <span class="talla">Talla: <?php echo $linia['talla']; ?></span>
                    </td>
                    <td><?php echo number_format($linia['preu'], 2, ',', '.'); ?> €</td>
                    <td>
                        <!-- Modificar la quantitat (recarrega la pàgina) -->
                        <form class="form-quantitat" method="get" action="index.php">
                            <input type="hidden" name="accio" value="modificar-cabas">
                            <input type="hidden" name="talla" value="<?php echo $idTalla; ?>">
                            <input type="number" name="quantitat" value="<?php echo $linia['quantitat']; ?>" min="1">
                            <button type="submit" title="Actualitzar">✓</button>
                        </form>
                    </td>
                    <td><?php echo number_format($linia['preu'] * $linia['quantitat'], 2, ',', '.'); ?> €</td>
                    <td><a href="index.php?accio=eliminar-cabas&talla=<?php echo $idTalla; ?>" class="eliminar" title="Eliminar">×</a></td>
                </tr>
            <?php } ?>
        </table>

        <p class="cabas-total">Total: <span><?php echo number_format($total, 2, ',', '.'); ?> €</span></p>

        <div class="cabas-botons">
            <a href="index.php?accio=buidar-cabas" class="boto boto-linia">Buidar el cabàs</a>
            <?php if ($usuariIdentificat) { ?>
                <a href="index.php?accio=finalitzar-compra" class="boto">Finalitzar la compra</a>
            <?php } else { ?>
                <a href="index.php?accio=login" class="boto">Inicia sessió per comprar</a>
            <?php } ?>
        </div>
    <?php } ?>
</div>
