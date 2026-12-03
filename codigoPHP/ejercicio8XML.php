<?php
/**
 * Ejercicio 08 (Tema 4) - Exportacion de departamentos a XML.
 *
 * 8. Pagina web que toma datos de una BD y los pasa a un archivo XML
 *
 * @author Juan Rivera Ordóñez
 * @since 03/11/2026
 * @version Última revisión: 03/12/2026
 */
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 8 XML</title>
    <link rel="stylesheet" href="../webroot/css/style.css">
    <style>
        h3 {
            text-align: center;
        }
    </style>
</head>

<body>
    <header id="inicio">
        <img src="../webroot/images/logo.png" alt="Logo de I.E.S. Los Sauces" class="logo">
        <h1>TEMA 4: Técnicas de acceso a datos en PHP</h1>
    </header>

    <?php
    require_once '../config/configDBPDO.php'; // Constantes de conexion a la base de datos (HOST, USER, PASSWORD)
    require_once '../core/231018libreriaValidacion.php'; // Libreria de validacion de formularios

    echo "<a href='../indexProyectoTema4.php'>⬅ Volver al inicio</a><br><br>";

    try {
       
        //creacion de conexion 
        $miDB = new PDO(HOST, USER, PASSWORD); // Conexión PDO

        $sql = 'SELECT T02_CodDepartamento, T02_DescDepartamento,T02_FechaCreacionDepartamento,T02_VolumenDeNegocio,T02_FechaBajaDepartamento FROM T02_Departamento';
        $consultaPreparada = $miDB->prepare($sql);
        $consultaPreparada->execute();

        if ($consultaPreparada->rowCount() > 0) {

            // Instanciamos el objeto DOMDocument (versión 1.0, codificación UTF-8)
            $documentoXML = new DOMDocument('1.0', 'UTF-8');
            // Formatear la salida para que el XML tenga saltos de línea (sea legible)
            $documentoXML->formatOutput = true;

            // Creamos el elemento raiz departamentos y lo añadimos al documento
            // Crea un nuevo nodo elemento: https://www.php.net/manual/es/domdocument.createelement.php
            $raiz = $documentoXML->createElement('departamentos');
            
            // Añade un nuevo hijo al final de los hijos: https://www.php.net/manual/es/domnode.appendchild.php
            $documentoXML->appendChild($raiz);

            // Recorremos los registros de la base de datos
            while ($oDepartamento = $consultaPreparada->fetchObject()) {

                // Creamos el departamento para cada registro
                // Uso de createElement: https://www.php.net/manual/es/domdocument.createelement.php
                $sDepartamento = $documentoXML->createElement('departamento');

                // Creamos el codigo, añadimos el texto y lo colgamos de departamento
                $sCodigo = $documentoXML->createElement('CodDepartamento');
                $sCodigo->appendChild($documentoXML->createTextNode($oDepartamento->T02_CodDepartamento));
                $sDepartamento->appendChild($sCodigo);

                // Creamos la descripcion, añadimos el texto y lo colgamos de departamento
                $sDescripcion = $documentoXML->createElement('DescDepartamento');
                $sDescripcion->appendChild($documentoXML->createTextNode($oDepartamento->T02_DescDepartamento));
                $sDepartamento->appendChild($sDescripcion);

                // Creamos la fecha de creacion, añadimos la fecha y lo colgamos de departamento
                $sFechaCreacion = $documentoXML->createElement('FechaCreacionDepartamento');
                $sFechaCreacion->appendChild($documentoXML->createTextNode($oDepartamento->T02_FechaCreacionDepartamento));
                $sDepartamento->appendChild($sFechaCreacion);
                
                // Creamos el volumen, añadimos el texto y lo colgamos de departamento
                $sVolumen = $documentoXML->createElement('VolumenDeNegocio');
                $sVolumen->appendChild($documentoXML->createTextNode($oDepartamento->T02_VolumenDeNegocio));
                $sDepartamento->appendChild($sVolumen); 

                // Creamos la fecha de creacion, añadimos la fecha y lo colgamos de departamento
                $sFechaBaja = $documentoXML->createElement('FechaBajaDepartamento');
                // Si la fecha es null o viene vacía, le pasamos un string vacío ''
                $sFechaBaja->appendChild($documentoXML->createTextNode($oDepartamento->T02_FechaBajaDepartamento ?? ''));
                $sDepartamento->appendChild($sFechaBaja);

                // Colgamos el departamento completo de la raiz departamentos
                $raiz->appendChild($sDepartamento);
            }

            // Guardamos el archivo XML generado en el servidor
            // Guarda el documento XML en un fichero: https://www.php.net/manual/es/domdocument.save.php
            if ($documentoXML->save($_SERVER["DOCUMENT_ROOT"] . '/JRODWESProyectoTema4/tmp/departamentos.xml')) {
                $documentoXML->save($_SERVER["DOCUMENT_ROOT"] . '/JRODWESProyectoTema4/tmp/departamentos.xml');
                // Mostramos el mensaje y el enlace web
                echo "<div class='mensaje-exito'>";
                echo "<h3>Exportacion completada con exito.</h3>";
                echo "<p>El archivo se ha guardado en: <b>".$_SERVER['DOCUMENT_ROOT'] ."/JRODWESProyectoTema4/tmp/departamentos.xml</b></p>";
                echo "<a href='../tmp/departamentos.xml' target='_blank' style='color: #155724; font-weight: bold; text-decoration: underline;'>Ver archivo XML</a>";
                echo "</div>"; 
            }else{
                echo "<div class='mensaje-exito'>";
                echo "<h3>ERROR: El archivo no se ha guardado.</h3>";
                echo "</div>";
            }
            

                                         
        }

        
    } catch (PDOException $e) {
        echo "<span style='color:red;'> Codigo de error: " . $e->getCode() . " <span><br/>";
        echo "<span style='color:red;'> Mensaje de error: " . $e->getMessage() . " <span><br/>";
    } finally {
        unset($miDB);
    }
    ?>

    <footer>
        <address>
            <p>&copy; 2025-2026 <span><a href="../../index.html">Juan Rivera Ordoñez</a></span>- I.E.S. Los Sauces</p>
            <a href="https://github.com/juanrivord/JRODWESProyectoTema4"><img src="../webroot/images/github.png"
                    alt="Imagen de github"></a>
            <a href="../indexProyectoTema4.php"><img src="../webroot/images/casita.png" alt="Imagen de una casita"></a>
        </address>
    </footer>
</body>

</html>