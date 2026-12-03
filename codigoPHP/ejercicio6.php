<?php
/**
 * Ejercicio 06 (Tema 4) - Carga de departamentos desde un array.
 *
 * 6. Pagina web que carga registros en la tabla departamento desde un array hardcodeado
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
    <title>Ejercicio 6</title>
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
        $fechaActual = new DateTime(); // Fecha actual, se usa como fecha de alta y de baja de algunos departamentos
        //creacion de conexion 
        $miDB = new PDO(HOST, USER, PASSWORD); // Conexión PDO

        //array de datos de departamentos
        //codigo, descripcion, fecha alta, volumen y fecha de baja
        $departamentos = [
            [
                "codDepartamento" => "DDD",
                "descDepartamento" => "descripcion a",
                "fechaAltaDepartamento" => "2025-05-07",
                "volumenNegocioDepartamento" => 33456.36,
                "fechaBajaDepartamento" => null,
            ],
            [
                "codDepartamento" => "EEE",
                "descDepartamento" => "descripcion b",
                "fechaAltaDepartamento" => "2020-05-07",
                "volumenNegocioDepartamento" => 10.43,
                "fechaBajaDepartamento" => $fechaActual->format("Y-m-d"),
            ],
            [
                "codDepartamento" => "FFF",
                "descDepartamento" => "descripcion c",
                "fechaAltaDepartamento" => $fechaActual->format("Y-m-d"),
                "volumenNegocioDepartamento" => 480000.01,
                "fechaBajaDepartamento" => null,
            ]
        ];

        //insercion con consulta preparada
        //iniciamos consulta dentro de un heredoc para que se pueda leer
        
        $sqlInsert = <<<sql
                    INSERT INTO T02_Departamento VALUES (
                    :codDepartamento,
                    :descDepartamento,
                    :fechaAltaDepartamento,
                    :volumenNegocioDepartamento,
                    :fechaBajaDepartamento)
                    sql;

        //preparamos la insercion
        $insercionDepartamento = $miDB->prepare($sqlInsert);

        //ejecutamos la insercion por cada departamento
        foreach ($departamentos as $valorDepartamento) {
            $insercionDepartamento->bindParam(":codDepartamento", $valorDepartamento["codDepartamento"]);
            $insercionDepartamento->bindParam(":descDepartamento", $valorDepartamento["descDepartamento"]);
            $insercionDepartamento->bindParam(":fechaAltaDepartamento", $valorDepartamento["fechaAltaDepartamento"]);
            $insercionDepartamento->bindParam(":volumenNegocioDepartamento", $valorDepartamento["volumenNegocioDepartamento"]);
            $insercionDepartamento->bindParam(":fechaBajaDepartamento", $valorDepartamento["fechaBajaDepartamento"]);
            $insercionDepartamento->execute();
        }

        echo "<h4>Insercion Completa</h4> <br/>";

        //hacer query de la tabla
        $consultaDepartamentos = $miDB->query('select * from T02_Departamento');
        echo '<table>';
        // mostrar la tabla
        echo '<tr class="titulo"> <td>Codigo</td> <td>Descripcion</td><td>FechaCreacion</td><td>VolumenNegocio</td><td>FechaBaja</td></tr>';

        while ($oDepartamento = $consultaDepartamentos->fetchObject()) {
            echo '<tr>';
            echo '<td>' . $oDepartamento->T02_CodDepartamento . '</td>';
            echo '<td>' . $oDepartamento->T02_DescDepartamento . '</td>';
            $fechaCreacionDepartamento = new DateTime($oDepartamento->T02_FechaCreacionDepartamento);
            echo '<td>' . $fechaCreacionDepartamento->format('d/m/Y') . '</td>';
            echo '<td>' . number_format($oDepartamento->T02_VolumenDeNegocio, 2, ',', '.') . ' €</td>';
            if (is_null($oDepartamento->T02_FechaBajaDepartamento)) {
                echo '<td></td>';
            } else {
                $fechaBajaDepartamento = new DateTime($oDepartamento->T02_FechaBajaDepartamento);
                echo '<td>' . $fechaBajaDepartamento->format('d/m/Y') . '</td>';
            }
            echo '</tr>';
        }
        echo '</table>';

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