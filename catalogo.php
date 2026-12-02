
<?php
$conexion = new mysqli("localhost", "root", "", "blooming");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");

$tipo = $_GET['tipo'] ?? 'todos';

if (!in_array($tipo, ['todos', 'productos', 'envoltorios'])) {
    $tipo = 'todos';
}

$productos = [];
$envoltorios = [];

if ($tipo == 'todos' || $tipo == 'productos') {
    $consultaProductos = "SELECT IDProducto, nombre, precio_unitario
                          FROM productos
                          ORDER BY IDProducto";

    $resultadoProductos = $conexion->query($consultaProductos);

    if ($resultadoProductos) {
        while ($fila = $resultadoProductos->fetch_assoc()) {
            $productos[] = $fila;
        }
    }
}

if ($tipo == 'todos' || $tipo == 'envoltorios') {
    $consultaEnvoltorios = "SELECT IDEnvoltorio, color, material, descripcion
                            FROM envoltorios
                            ORDER BY IDEnvoltorio";

    $resultadoEnvoltorios = $conexion->query($consultaEnvoltorios);

    if ($resultadoEnvoltorios) {
        while ($fila = $resultadoEnvoltorios->fetch_assoc()) {
            $envoltorios[] = $fila;
        }
    }
}



// BUSCAR AUTOMÁTICAMENTE LAS FOTOGRAFÍAS DEL CATÁLOGO
function obtenerImagenCatalogo($tipo, $id) {

    $carpeta = ($tipo == 'productos')
        ? 'images/catalogo/productos/'
        : 'images/catalogo/envoltorios/';

    $nombre = ($tipo == 'productos')
        ? 'producto' . $id
        : 'envoltorio' . $id;

    $extensiones = ['jpg', 'jpeg', 'webp', 'png', 'avif'];

    foreach ($extensiones as $extension) {
        $ruta = $carpeta . $nombre . '.' . $extension;

        if (file_exists(__DIR__ . '/' . $ruta)) {
            return $ruta;
        }
    }

    return null;
}




?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Catálogo | Blooming</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .catalogo-contenedor {
            max-width: 1150px;
            margin: 50px auto;
            padding: 25px;
        }

        .catalogo-encabezado {
            text-align: center;
            margin-bottom: 35px;
        }

        .catalogo-encabezado h1 {
            color: #536652;
            font-family: 'Playfair Display', serif;
            font-size: 38px;
        }

        .catalogo-encabezado p {
            color: #777;
        }

        .catalogo-filtros {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 40px;
        }

        .catalogo-filtros a {
            text-decoration: none;
            padding: 11px 22px;
            border-radius: 25px;
            background: #eeeee4;
            color: #536652;
            transition: 0.3s;
        }

        .catalogo-filtros a:hover,
        .catalogo-filtros a.activo {
            background: #81957e;
            color: white;
        }

        .catalogo-seccion h2 {
            color: #536652;
            margin: 35px 0 20px;
            font-family: 'Playfair Display', serif;
        }

        .catalogo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 22px;
        }

        .catalogo-tarjeta {
            background: #fff;
            border: 1px solid #eeeee4;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.06);
            transition: transform 0.3s;
        }

        .catalogo-tarjeta:hover {
            transform: translateY(-5px);
        }

        .catalogo-icono {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: #dce5d8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            margin-bottom: 18px;
        }



        /* FOTOGRAFÍAS DEL CATÁLOGO */

.catalogo-imagen {
    width: 100%;
    height: 180px;
    object-fit: cover;
    object-position: center;
    border-radius: 14px;
    margin-bottom: 18px;
    display: block;
    transition: transform 0.3s ease;
}

.catalogo-tarjeta:hover .catalogo-imagen {
    transform: scale(1.02);
}






        .catalogo-tarjeta h3 {
            color: #536652;
            margin-bottom: 12px;
        }

        .catalogo-tarjeta p {
            color: #777;
            margin: 7px 0;
        }

        .catalogo-precio {
            color: #a98279;
            font-weight: bold;
            font-size: 20px;
            margin-top: 18px;
        }

        .catalogo-vacio {
            text-align: center;
            color: #888;
            padding: 25px;
        }

        @media(max-width: 600px) {
            .catalogo-contenedor {
                padding: 15px;
            }

            .catalogo-encabezado h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

    <header class="blooming-header">
        <div class="header-brand">
            <img src="images/logo-blooming.jpeg"
                 alt="Logo de Blooming"
                 class="brand-logo">

            <div>
                <span class="brand-name">Blooming</span>
                <span class="brand-subtitle">
                    Jardines Efímeros para Almas que Renacen en Pétalos
                </span>
            </div>
        </div>

        <nav class="main-nav">
            <a href="http://localhost/blooming/">Inicio</a>
            <a href="http://localhost/blooming/catalogo.php">Catálogo</a>
        </nav>
    </header>

    <main class="catalogo-contenedor">

        <div class="catalogo-encabezado">
            <h1>Nuestro catálogo</h1>
            <p>Descubre los productos y envoltorios de Blooming.</p>
        </div>

        <nav class="catalogo-filtros">
            <a href="catalogo.php?tipo=todos"
               class="<?= $tipo == 'todos' ? 'activo' : '' ?>">
                Todos
            </a>

            <a href="catalogo.php?tipo=productos"
               class="<?= $tipo == 'productos' ? 'activo' : '' ?>">
                Productos
            </a>

            <a href="catalogo.php?tipo=envoltorios"
               class="<?= $tipo == 'envoltorios' ? 'activo' : '' ?>">
                Envoltorios
            </a>
        </nav>

        <?php if ($tipo == 'todos' || $tipo == 'productos'): ?>

            <section class="catalogo-seccion">

                <h2>✿ Nuestros productos</h2>

                <?php if (count($productos) > 0): ?>

                    <div class="catalogo-grid">

                        <?php foreach ($productos as $producto): ?>

                            <article class="catalogo-tarjeta">





                            <?php
$imagen = obtenerImagenCatalogo(
    'productos',
    $producto['IDProducto']
);
?>

<?php if ($imagen): ?>

    <img
        src="<?= htmlspecialchars($imagen) ?>"
        alt="<?= htmlspecialchars($producto['nombre']) ?>"
        class="catalogo-imagen"
        loading="lazy"
    >

<?php else: ?>

    <div class="catalogo-icono">🌿</div>

<?php endif; ?>

                                





                                <h3>
                                    <?= htmlspecialchars($producto['nombre']) ?>
                                </h3>

                                <p>
                                    Producto #<?= $producto['IDProducto'] ?>
                                </p>

                                <div class="catalogo-precio">
                                    $<?= number_format(
                                        (float)$producto['precio_unitario'],
                                        2
                                    ) ?>
                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <p class="catalogo-vacio">
                        No hay productos registrados.
                    </p>

                <?php endif; ?>

            </section>

        <?php endif; ?>


        <?php if ($tipo == 'todos' || $tipo == 'envoltorios'): ?>

            <section class="catalogo-seccion">

                <h2>❀ Nuestros envoltorios</h2>

                <?php if (count($envoltorios) > 0): ?>

                    <div class="catalogo-grid">

                        <?php foreach ($envoltorios as $envoltorio): ?>

                            <article class="catalogo-tarjeta">

                            
<?php
$imagen = obtenerImagenCatalogo(
    'envoltorios',
    $envoltorio['IDEnvoltorio']
);
?>

<?php if ($imagen): ?>
    <img
        src="<?= htmlspecialchars($imagen) ?>"
        alt="<?= htmlspecialchars($envoltorio['descripcion']) ?>"
        class="catalogo-imagen"
        loading="lazy"
    >
<?php else: ?>
    <div class="catalogo-icono">🎀</div>
<?php endif; ?>
    

                                <h3>
                                    <?= htmlspecialchars($envoltorio['descripcion']) ?>
                                </h3>

                                <p>
                                    Color:
                                    <?= htmlspecialchars($envoltorio['color']) ?>
                                </p>

                                <p>
                                    Material:
                                    <?= htmlspecialchars($envoltorio['material']) ?>
                                </p>

                                <p>
                                    Envoltorio #<?= $envoltorio['IDEnvoltorio'] ?>
                                </p>

                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <p class="catalogo-vacio">
                        No hay envoltorios registrados.
                    </p>

                <?php endif; ?>

            </section>

        <?php endif; ?>

    </main>

</body>
</html>

<?php
$conexion->close();
?>
