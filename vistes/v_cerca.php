<!-- vistes/v_cerca.php -->
<div class="titol-seccio">
    <p class="etiqueta">Cercador</p>
    <!-- htmlentities: el text el escriu l'usuari, així evitem XSS -->
    <h2>Resultats per «<?php echo htmlentities($text, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>»</h2>
</div>

<section id="cataleg">
    <div id="productes">
        <?php if (count($productes) == 0) { ?>
            <p class="cabas-buit">No hem trobat cap joia amb aquest text.</p>
        <?php } else { ?>
            <?php include __DIR__ . "/v_productes.php"; ?>
        <?php } ?>
    </div>
</section>

<!-- Aquí es posa el detall del producte (FETCH) -->
<section id="detall"></section>
