[README.md](https://github.com/user-attachments/files/31232239/README.md)
# CalculApp

Aplicación web para calcular la cantidad exacta de un producto a utilizar según un porcentaje configurable, con registro y consulta del historial de cálculos en base de datos.

Proyecto de fin de ciclo del Técnico Superior en Desarrollo de Aplicaciones Web (DAW) — desarrollado íntegramente desde cero, sin frameworks, para demostrar comprensión de los fundamentos: arquitectura MVC, POO con herencia, acceso seguro a datos y consumo de AJAX.

**Origen del proyecto:** nace de una necesidad real detectada en mi puesto de trabajo en una empresa de venta online de cosmética natural. Una parte importante de las consultas de clientes era sobre cuánto producto añadir según un porcentaje de uso recomendado — CalculApp automatiza ese cálculo para que el cliente lo resuelva por sí mismo, sin depender del equipo de atención al cliente.

## Funcionalidad

- Selección de un producto desde un listado almacenado en base de datos.
- Carga dinámica (AJAX) de los porcentajes asociados a ese producto, sin recargar la página.
- Cálculo de la cantidad resultante según el porcentaje elegido.
- Guardado del cálculo (producto, porcentaje, resultado y fecha) en base de datos.
- Consulta del historial de cálculos realizados.

## Arquitectura

Patrón MVC implementado en PHP orientado a objetos:

```
CalculApp/
├── Modelo/
│   ├── BaseModelo.php       # Conexión PDO a MySQL (clase base)
│   ├── ModeloProducto.php   # extends BaseModelo
│   ├── ModeloPorcentaje.php # extends BaseModelo
│   └── ModeloCalculo.php    # extends BaseModelo
├── Controlador/
│   ├── ControladorProducto.php
│   ├── ControladorPorcentaje.php
│   └── ControladorCalculo.php
├── Vista/
│   ├── Principal.php
│   ├── Plantillas/ (header.php, footer.php)
│   ├── css/style.css
│   └── js/script.js
├── config/
│   └── db_config.php
└── index.php                # Router: dirige la petición al controlador según ?accion=
```

Todos los modelos heredan de `BaseModelo`, que centraliza la conexión PDO (modo excepción, `emulate_prepares` desactivado, fetch en modo asociativo). El enrutamiento es un `switch` simple sobre el parámetro `accion` en `index.php`.

## Stack

- **Backend:** PHP (POO, sin framework)
- **Base de datos:** MySQL, acceso vía PDO con sentencias preparadas (previene inyección SQL)
- **Frontend:** HTML5, CSS3 (Custom Properties, diseño responsive), JavaScript (Fetch API / AJAX)

## Cómo levantar el proyecto localmente

1. Clonar el repositorio y colocarlo en el directorio servido por tu entorno local (XAMPP, Laragon, etc.).
2. Crear la base de datos `calculapp` en MySQL con las tablas `Producto`, `porcentajes` y `calculos` (ver más abajo).
3. Ajustar las credenciales de conexión en `config/db_config.php` si no usas las de por defecto (`root` / sin contraseña).
4. Acceder a `index.php` desde el navegador.

> **Nota:** actualmente `config/db_config.php` va commiteado con credenciales de desarrollo local. En una versión futura se moverá a variables de entorno (`.env`) excluidas del repositorio vía `.gitignore`.

### Esquema de base de datos

```sql
CREATE TABLE IF NOT EXISTS producto (
    id INT NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(255) NOT NULL,
    unidad_medida VARCHAR(100) NOT NULL,
    PRIMARY KEY (id)
);

CREATE TABLE IF NOT EXISTS porcentajes (
    id INT NOT NULL AUTO_INCREMENT,
    valor DECIMAL(5,2) NOT NULL,
    producto_id INT NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_porcentajes_producto
        FOREIGN KEY (producto_id) REFERENCES producto(id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS calculo (
    id_calculo INT NOT NULL AUTO_INCREMENT,
    producto_id INT NOT NULL,
    porcentaje_id INT NOT NULL,
    resultado DECIMAL(10,2) NOT NULL,
    fecha DATETIME NOT NULL,
    PRIMARY KEY (id_calculo),
    CONSTRAINT fk_calculo_producto
        FOREIGN KEY (producto_id) REFERENCES producto(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_calculo_porcentaje
        FOREIGN KEY (porcentaje_id) REFERENCES porcentajes(id)
        ON DELETE CASCADE ON UPDATE CASCADE
);
```

`producto` tiene una relación 1:N con `porcentajes` (cada producto puede tener varios porcentajes de uso válidos). `producto` y `porcentajes` tienen ambas una relación 1:N con `calculo` (cada cálculo referencia exactamente un producto y un porcentaje). Todas las FK usan `ON DELETE CASCADE` / `ON UPDATE CASCADE`.

## Pruebas

Se ha realizado una batería de 15 pruebas funcionales mediante la técnica de caja negra, cubriendo carga inicial, selección de producto/porcentaje vía AJAX, cálculo, validación de entradas (producto/porcentaje no seleccionado, cantidad cero o negativa) y persistencia del historial. Todas las pruebas superadas.

## Estado del proyecto

Proyecto funcional y cerrado como entrega de fin de ciclo (defendido en convocatoria de junio 2026). Posibles vías futuras: despliegue en producción, panel de administración para gestionar el catálogo sin acceso directo a la BD, historial de cálculos con JOIN a producto/porcentaje, diseño responsive para móvil, y exportación de resultados a PDF/CSV. Mejora técnica pendiente: mover credenciales a `.env`.

## Autor

Javier Benedicto Martín — [LinkedIn](#) · JavierBenedicto@proton.me
