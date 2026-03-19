<?php include 'Plantillas/header.php'; ?>

    <div class="banner-calculos">Cálculos anteriores</div>

    <div class="seccion-resultados">
        <button class="btn-mostrar">Mostrar</button>
        <div class="caja-resultados">
            <?php if (isset($calculos)): ?>
                <ul>
                    <?php foreach ($calculos as $calculo): ?>
                        <li><?php echo $calculo; ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>No hay resultados disponibles</p>
            <?php endif; ?>
        </div>
    </div>

<?php include 'Plantillas/footer.php'; ?>