<?php
/**
 * Ejercicio 01 (Tema 4) - Conexion a la base de datos con PDO.
 *
 * Conexión a la base de datos con la clase PDO: muestra los atributos de la conexion
 * y prueba tambien una conexion con una contraseña incorrecta para gestionar el error.
 *
 * @author Juan Rivera Ordóñez
 * @since 16/10/2026
 * @version Última revisión: 03/12/2026
 */
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ejercicio 1</title>
        <link rel="stylesheet" href="../webroot/css/style.css">
        <style>
            .azul{
                color:blue;
            }
            .rojo{
                color:red;
            }
        </style>
    </head>
    <body>
        <header id="inicio">
            <img src="../webroot/images/logo.png" alt="Logo de I.E.S. Los Sauces" class="logo">
            <h1>TEMA 4: Técnicas de acceso a datos en PHP</h1>
        </header>

        <?php
        require_once '../core/231018libreriaValidacion.php'; // Libreria de validacion de formularios
        require_once '../config/configDBPDO.php'; // Constantes de conexion a la base de datos (HOST, USER, PASSWORD)

        echo "<a href='../indexProyectoTema4.php'>⬅ Volver al inicio</a><br><br>";

        // Nombres de los atributos de la conexion PDO que se van a mostrar
        $aAtributosConexion = [
            'AUTOCOMMIT', 'ERRMODE' , 'CASE' , 'CLIENT_VERSION', 'CONNECTION_STATUS',
            'ORACLE_NULLS', 'PERSISTENT', 'PREFETCH', 'SERVER_INFO', 'SERVER_VERSION', 'TIMEOUT'
        ];


        // CONEXION ACERTADA
        try{
            $miDB = new PDO(HOST,USER,PASSWORD); // Conexion PDO con la base de datos
            echo "Conectado a MariaDB con exito!<br/><br>";
            echo $miDB->getAttribute(PDO::ATTR_CONNECTION_STATUS)."<br/>";
            // echo $miDB->getAttribute(PDO::ATTR_FETCH_TABLE_NAMES)."<br/>";
            echo $miDB->getAttribute(PDO::ATTR_SERVER_VERSION)."<br/>";

            foreach ($aAtributosConexion as $atributo) {
                echo "PDO: ATTR: ".$atributo.": ";
                try {
                    echo '<span class="azul">'.$miDB->getAttribute( constant( "PDO::ATTR_$atributo" ) ) . "</span><br>";
                } catch ( PDOException $miExceptionPDO ) {
                    echo '<span class="rojo"> <b>Error: </b>'.$miExceptionPDO->getMessage().' <b>con código de error:</b> '.$miExceptionPDO->getCode()."</span><br>";
                }
            }

            
        } catch (PDOException $e) {
            echo "ERROR: ".$e->getMessage()."<br/>";
        } finally{
            unset($miDB);
        }


        echo "<hr>";


        // PRUEBA DE MALA CONEXION
        try{
            $miDB = new PDO(HOST,USER,"incorecto"); // Conexion PDO con una contraseña incorrecta para provocar el error
            echo "Conectado a MariaDB <br/><br>";

        } catch (PDOException $e) {
            echo "ERROR: No se pudo conectar a MariaDB!<br/><br>";
            echo "ERROR: ".$e->getMessage()."<br/>";
        } finally{
            unset($miDB);
        }

        
        ?>
        
        <footer>
            <address>
                <p>&copy; 2025-2026 <span><a href="../indexProyectoTema4.php">Juan Rivera Ordoñez</a></span>- I.E.S. Los Sauces</p>
                <a href="https://github.com/juanrivord/JRODWESProyectoTema4"><img src="../webroot/images/github.png" alt="Imagen de github"></a>
                <a href="../indexProyectoTema4.php"><img src="../webroot/images/casita.png" alt="Imagen de una casita"></a>
            </address>
        </footer>
    </body>
</html>