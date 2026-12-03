<?php
/**
 * Proyecto Tema 4 - Indice de ejercicios.
 *
 * Indice de los ejercicios del Tema 4 (Tecnicas de acceso a datos en PHP) con enlaces
 * a los scripts de la base de datos, para ejecutar cada ejercicio y para mostrar su codigo fuente.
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
    <title>DWES. Juan Rivera Ordoñez</title>
    <link rel="stylesheet" href="./webroot/css/style.css">
    <script src="./webroot/script/script.js"></script>
</head>

<body>
    <header id="inicio">
        <img src="./webroot/images/logo.png" alt="Logo de I.E.S. Los Sauces" class="logo">
        <h1>TEMA 4: Técnicas de acceso a datos en PHP</h1>
    </header>
    <main>

        <table>
            <thead>
                <tr>
                    <th>Script</th>
                    <th>Código</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>CreaDBJRODWESProyectoTema4</td>
                    <td><a class="btn btn-codigo" href="mostrarcodigo/muestraCreaSQL.php">Código</a></td>
                </tr>
                <tr>
                    <td>CargaInicialDBJRODWESProyectoTema4</td>
                    <td><a class="btn btn-codigo" href="mostrarcodigo/muestraCargaSQL.php">Código</a></td>
                </tr>
                <tr>
                    <td>BorraDBJRODWESProyectoTema4</td>
                    <td><a class="btn btn-codigo" href="mostrarcodigo/muestraBorraSQL.php">Código</a></td>
                </tr>
                <tr>
                    <td>ConfigDBPDO</td>
                    <td><a class="btn btn-codigo" href="mostrarcodigo/muestraConfigDBPDO.php">Código</a></td>
                </tr>
            </tbody>
        </table>
        
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre de la práctica</th>
                    <th>Ejecutar PDO</th>
                    <th>Código PDO</th>
                    <th>Ejecutar MySQLi</th>
                    <th>Código MySQLi</th>
                </tr>
            </thead>
            
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Conexión a la base de datos con la cuenta usuario y tratamiento de errores.</td>
                    <td><a class="btn btn-ejecutar" href="./codigoPHP/ejercicio1.php">Ejecutar</a></td>
                    <td><a class="btn btn-codigo" href="./mostrarcodigo/muestraEjercicio1.php">Codigo</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Mostrar el contenido de la tabla Departamento y el número de registros.</td>
                    <td><a class="btn btn-ejecutar" href="./codigoPHP/ejercicio2.php">Ejecutar</a></td>
                    <td><a class="btn btn-codigo" href="./mostrarcodigo/muestraEjercicio2.php">Codigo</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Formulario para añadir un departamento a la tabla Departamento con validación de entrada y control de errores.</td>
                    <td><a class="btn btn-ejecutar" href="./codigoPHP/ejercicio3.php">Ejecutar</a></td>
                    <td><a class="btn btn-codigo" href="./mostrarcodigo/muestraEjercicio3.php">Codigo</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Formulario de búsqueda de departamentos por descripción (por una parte del campo DescDepartamento,
                         si el usuario no pone nada deben aparecer todos los departamentos).</td>
                    <td><a class="btn btn-ejecutar" href="./codigoPHP/ejercicio4.php">Ejecutar</a></td>
                    <td><a class="btn btn-codigo" href="./mostrarcodigo/muestraEjercicio4.php">Codigo</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Pagina web que añade tres registros a nuestra tabla Departamento utilizando tres instrucciones
                        insert y una transacción, de tal forma que se añadan los tres registros o no se añada ninguno.</td>
                    <td><a class="btn btn-ejecutar" href="./codigoPHP/ejercicio5.php">Ejecutar</a></td>
                    <td><a class="btn btn-codigo" href="./mostrarcodigo/muestraEjercicio5.php">Codigo</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>Pagina web que cargue registros en la tabla Departamento desde un array "departamentosnuevos" utilizando una consulta preparada.</td>
                    <td><a class="btn btn-ejecutar" href="./codigoPHP/ejercicio6.php">Ejecutar</a></td>
                    <td><a class="btn btn-codigo" href="./mostrarcodigo/muestraEjercicio6.php">Codigo</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                </tr>
                <tr>
                    <td>7</td>
                    <td>Página web que toma datos (código y descripción) de un fichero xml y los añade a la tabla
                        Departamento de nuestra base de datos. (IMPORTAR). El fichero importado se encuentra en el
                        directorio .../tmp/ del servidor.
                    </td>
                    <td>
                        <a class="btn btn-ejecutar" href="./codigoPHP/ejercicio7XML.php">Ejecutar XML</a>
                        <a class="btn btn-ejecutar" href="./codigoPHP/ejercicio7JSON.php">Ejecutar JSON</a>
                    </td>
                    <td>
                        <a class="btn btn-codigo" href="./mostrarcodigo/muestraEjercicio7XML.php">Codigo XML</a>
                        <a class="btn btn-codigo" href="./mostrarcodigo/muestraEjercicio7JSON.php">Codigo JSON</a>
                    </td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                </tr>
                <tr>
                    <td>8</td>
                    <td>Página web que toma datos (código y descripción) de la tabla Departamento y guarda en un
                        fichero departamento.xml. (COPIA DE SEGURIDAD / EXPORTAR). El fichero exportado se
                        encuentra en el directorio .../tmp/ del servidor.</td>
                    <td>
                        <a class="btn btn-ejecutar" href="./codigoPHP/ejercicio8XML.php">Ejecutar XML</a>
                        <a class="btn btn-ejecutar" href="./codigoPHP/ejercicio8JSON.php">Ejecutar JSON</a>
                    </td>
                    <td>
                        <a class="btn btn-codigo" href="./mostrarcodigo/muestraEjercicio8XML.php">Codigo XML</a>
                        <a class="btn btn-codigo" href="./mostrarcodigo/muestraEjercicio8JSON.php">Codigo JSON</a>
                    </td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                    <td><a class="bloqueado">Bloqueado</a></td>
                </tr>
                
            </tbody>
            
        </table>
        
    </main>
    <footer>
        <address>
            <p>&copy; 2025-2026 <span><a href="../index.html">Juan Rivera Ordoñez</a></span>- I.E.S. Los Sauces</p>
            <a href="https://github.com/juanrivord/JRODWESProyectoTema4"><img src="./webroot/images/github.png" alt="Imagen de github"></a>
        </address>
    </footer>
</body>
</html>
