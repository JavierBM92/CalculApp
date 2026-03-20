<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CalculApp</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="header">
        <h1>CalculApp</h1>
        <p>Calcula tus porcentajes</p>
    </div>
    <div class="main">

        <div class="fila-selectores">
            <div class="seccion-selector">
                <div class="desplegable">
                    <button class="desplegable-btn">Producto</button>
                    <ul class="desplegable-lista" id="lista-productos"></ul>
                </div>
            </div>
            <div class="seccion-selector">
                <div class="desplegable">
                    <button class="desplegable-btn">%</button>
                    <ul class="desplegable-lista" id="lista-porcentajes"></ul>
                </div>
            </div>
        </div>

        <div class="seccion-calcular">
            <input class="input-cantidad" type="number" placeholder="Cantidad total a preparar"/>
            <span class="flecha">&#8594;</span>
            <div class="label-cantidad">Cantidad a usar</div>
            <button class="btn-calcular">Calcular</button>
        

        
            <form action="../Controlador/ControladorCalculo.php" method="POST">
                <input type="hidden" name="producto_id" value=""/>
                <input type="hidden" name="porcentaje_id" value=""/>
                <input type="hidden" name="resultado" value=""/>
                <button class="btn-guardar" type="submit">Guardar resultado</button>
            </form>
        </div>