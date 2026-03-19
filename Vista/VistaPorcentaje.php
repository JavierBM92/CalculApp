<?php include 'Plantillas/header.php'; ?>

    <div class="seccion-selector">
        <div class="desplegable">
            <button class="desplegable-btn">%</button>
            <ul class="desplegable-lista" id="lista-porcentajes">
                <?php if (isset($porcentajes)): ?>
                    <?php foreach ($porcentajes as $porcentaje): ?>
                        <li><?php echo $porcentaje; ?></li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>No hay porcentajes disponibles</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

<?php include 'Plantillas/footer.php'; ?>