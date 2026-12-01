<!-- vistes/v_cabas.php -->
<div class="cabas">
    <h2>El teu cabàs</h2>

    <?php if (count($linies) == 0) { ?>
        <p class="cabas-buit">El teu cabàs està buit.</p>
        <a href="index.php?accio=llistar-categories" class="boto">Veure col·leccions</a>
    <?php } else { ?>
        <table>
            <tr>
                <th colspan="2">Producte</th>
                <th>Preu</th>
                <th>Quantitat</th>
                <th>Import</th>
            </tr>
            <?php foreach ($linies as $linia) { ?>
                <tr>
                    <td><img src="<?php echo $linia['imatge']; ?>" alt="<?php echo $linia['nom']; ?>"></td>
                    <td>
                        <?php echo $linia['nom']; ?>
                        <span class="talla">Talla: <?php echo $linia['talla']; ?></span>
                    </td>
                    <td><?php echo number_format($linia['preu'], 2, ',', '.'); ?> €</td>
                    <td><?php echo $linia['quantitat']; ?></td>
                    <td><?php echo number_format($linia['preu'] * $linia['quantitat'], 2, ',', '.'); ?> €</td>
                </tr>
            <?php } ?>
        </table>

        <p class="cabas-total">Total: <span><?php echo number_format($total, 2, ',', '.'); ?> €</span></p>

        <div class="cabas-botons">
            <a href="index.php?accio=buidar-cabas" class="boto boto-linia">Buidar el cabàs</a>
            <!-- De moment no és funcional: la compra es farà a la sessió 5 -->
            <button type="button" class="boto">Finalitzar la compra</button>
        </div>
    <?php } ?>
</div>
