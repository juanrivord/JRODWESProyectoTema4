<?php
/**
 * Proyecto Tema 4 - Mostrar codigo de CargaInicialDBJRODWESProyectoTema4.sql.
 *
 * Muestra el codigo fuente del archivo CargaInicialDBJRODWESProyectoTema4.sql resaltado con highlight_file().
 *
 * @author Juan Rivera Ordóñez
 * @since 15/10/2026
 * @version Última revisión: 03/12/2026
 */
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Código de CargaInicialDBJRODWESProyectoTema4.sql</title>
    </head>
    <body>
        <?php
        $archivo = '../scriptDB/CargaInicialDBJRODWESProyectoTema4.sql'; // Ruta del archivo cuyo codigo se va a mostrar
 
        // Si el archivo existe se muestra su codigo resaltado, si no, un mensaje de error
        if ($archivo && file_exists($archivo) ) {
            echo "<a href='../indexProyectoTema4.php'>⬅ Volver al inicio</a><hr>";
            echo "<h2>Viendo el codigo de: " . htmlspecialchars($archivo) . "</h2>";
            highlight_file($archivo);
            // funcion nativa de PHP, lee el archivo y lo imprime con colores.
        
        } else {
            echo "<h2>Error: El archivo no existe.</h2>";
            echo "<a href='../indexProyectoTema4.php'>⬅ Volver al inicio</a>";
        }
        ?>
    </body>
</html>
