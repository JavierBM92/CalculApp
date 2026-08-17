<?php

include_once 'Plantillas/header.php'; 
?>
<div class="fila-selectores">
    
    <div class="seccion-selector">
        <div class="desplegable">
            <button class="desplegable-btn">Producto</button>
            <ul class="desplegable-lista" id="lista-productos">
                <?php if (isset($productos)): ?>
                    <?php foreach ($productos as $producto): ?>
                        <li data-id="<?php echo $producto['id']; ?>">
                            <?php echo $producto["nombre"]; ?>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>No hay productos disponibles</li>
                <?php endif; ?>
            </ul>
        </div>
    
        <div class="desplegable">
            <button class="desplegable-btn">%</button>
            <ul class="desplegable-lista" id="lista-porcentajes">
                <?php if (isset($porcentajes)): ?>
                    <?php foreach ($porcentajes as $porcentaje): ?>
                        <li><?php echo $porcentaje["valor"]; ?>%</li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>No hay porcentajes disponibles</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

</div>
    <div class="seccion-calcular">
        <input class="input-cantidad" type="number" placeholder="Cantidad total a preparar en mililítros o gramos"/>
        
        <div class="label-cantidad">Cantidad a usar ml/gr</div>

            <form id="form-guardar" action="/calculapp/index.php?accion=guardar" method="POST">
                <input type="hidden" name="producto_id" id="hidden-producto" value=""/>
                <input type="hidden" name="porcentaje_id" id="hidden-porcentaje" value=""/>
                <input type="hidden" name="resultado" id="hidden-resultado" value=""/>
            </form>
            
        </div>

        <div class="espacio-botones">       
                <button class="btn-calcular">Calcular</button>
                <button class="btn-guardar" type="button">Guardar resultado</button>
        </div>
    </div> 
<div class="banner-calculos">Cálculos anteriores</div>

<div class="seccion-resultados">
    <button class="btn-mostrar">Mostrar</button>
    <div class="caja-resultados">
        <?php if (isset($calculos) && !empty($calculos)): ?>
            <ul>
                <?php foreach ($calculos as $calculo): ?>
                    <li><?php echo $calculo['resultado'] . ' — ' . $calculo['fecha']; ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No hay resultados</p>
        <?php endif; ?>
    </div>
</div>
<?php

include_once 'Plantillas/footer.php';
?>