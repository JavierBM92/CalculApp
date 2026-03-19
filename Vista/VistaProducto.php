<?php include 'Plantillas/header.php'; ?>

    <div class="seccion-selector">
        <div class="desplegable">
            <button class="desplegable-btn">Producto</button>
            <ul class="desplegable-lista" id="lista-productos">
                <?php if (isset($productos)): ?>
                    <?php foreach ($productos as $producto): ?>
                        <li><?php echo $producto; ?></li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>No hay productos disponibles</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

<?php include 'Plantillas/footer.php'; ?>