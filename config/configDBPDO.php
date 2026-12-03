<?php
/**
 * Proyecto Tema 4 - Configuracion de acceso a la base de datos.
 *
 * Archivo de configuración de acceso a la base de datos MariaDB.
 * Permite alternar fácilmente entre el entorno de Explotacion, Clase y Casa
 * comentando y descomentando el bloque de constantes correspondiente.
 *
 * @author Juan Rivera Ordóñez
 * @since 21/10/2026
 * @version Última revisión: 03/12/2026
 */

// Zona horaria de la aplicacion: si no es la de Madrid, la establecemos
if (date_default_timezone_get()!="Europe/Madrid") date_default_timezone_set("Europe/Madrid");

// ------------------------------------------------------------------
// CONSTANTES DE CONEXION
// HOST     -> DSN de PDO (servidor y nombre de la base de datos)
// USER     -> usuario de la base de datos
// PASSWORD -> contraseña del usuario de la base de datos
// ------------------------------------------------------------------

// CONF EXPLOTACION

define('HOST', "mysql:host=localhost;dbname=DBJRODWESProyectoTema4");
define('USER', "userJRODWESProyectoTema4");
define('PASSWORD', "EcL3o3u6qepkH!u!");


// CONF CLASE

// define('HOST', "mysql:host=daw200.local.ieslossauces.es;dbname=DBJRODWESProyectoTema4");
// define('SERVER', "daw200.local.ieslossauces.es");
// define('USER', "userJRODWESProyectoTema4");

// define('PASSWORD', "paso");

// CONF CASA

// define('HOST', "mysql:host=192.168.1.108;dbname=DBJRODWESProyectoTema4");
// define('SERVER', "192.168.1.108");
// define('USER', "adminsql");

?>