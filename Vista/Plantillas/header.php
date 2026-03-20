<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CalculApp</title>
    <link rel="stylesheet" href="../Vista/css/style.css">
</head>
<body>
    <div class="header">
        <h1>CalculApp</h1>
        <p>Calcula tus porcentajes</p>
    </div>
    <div class="main">

        <div class="seccion-calcular">
            <div class="label-cantidad">Cantidad total a preparar</div>
            <span class="flecha">&#8594;</span>
            <input class="input-cantidad" type="number" placeholder="Cantidad a usar"/>
            <button class="btn-calcular">Calcular</button>
        </div>

        <div class="seccion-guardar">
            <form action="../Controlador/ControladorCalculo.php" method="POST">
                <input type="hidden" name="producto_id" value=""/>
                <input type="hidden" name="porcentaje_id" value=""/>
                <input type="hidden" name="resultado" value=""/>
                <button class="btn-guardar" type="submit">Guardar resultado</button>
            </form>
        </div>
        
    </div>