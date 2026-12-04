<?php

require 'conexion.php';

// Consultamos todos los registros de la tabla software.
$resultado = mysqli_query(
    $conexion,
    "SELECT * FROM software ORDER BY id_software DESC"
);

// Si la consulta falla, detenemos la página.
if (!$resultado) {
    exit('No fue posible consultar los registros de software.');
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Software | Mi inventario</title>

    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<header>
    <h1>Software</h1>
    <p>Mi inventario · Nombre del grupo</p>
</header>

<main>

    <p>
        <a href="index.php">← Volver al inicio</a>
    </p>

    <?php if (isset($_GET['guardado']) && $_GET['guardado'] === '1'): ?>

        <p class="aviso">
            Registro guardado correctamente.
        </p>

    <?php endif; ?>


    <section class="caja">

        <h2>Registrar software</h2>

        <form action="registrar_software.php" method="post">

            <label for="nombre">Nombre</label>
            <input
                id="nombre"
                name="nombre"
                type="text"
                maxlength="100"
                required
            >

            <label for="version">Versión</label>
            <input
                id="version"
                name="version"
                type="text"
                maxlength="50"
                required
            >

            <label for="licencia">Licencia</label>
            <input
                id="licencia"
                name="licencia"
                type="text"
                maxlength="100"
                required
            >

            <label for="id_equipo">ID del equipo</label>
            <input
                id="id_equipo"
                name="id_equipo"
                type="number"
                required
            >

            <button type="submit">
                Guardar
            </button>

        </form>

    </section>


    <section class="caja">

        <h2>Registros de software</h2>

        <div class="tabla-contenedor">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Versión</th>
                        <th>Licencia</th>
                        <th>ID Equipo</th>
                    </tr>

                </thead>

                <tbody>

                    <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>

                        <tr>

                            <td>
                                <?= $fila['id_software'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($fila['nombre']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($fila['version']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($fila['licencia']) ?>
                            </td>

                            <td>
                                <?= $fila['id_equipo'] ?>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>


        <?php if (mysqli_num_rows($resultado) === 0): ?>

            <p>Aún no hay registros de software.</p>

        <?php endif; ?>

    </section>

</main>

</body>

</html>