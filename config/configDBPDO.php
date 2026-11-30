<?php
/*
 * Juan Rivera Ordoñez
 * Archivo de configuración de acceso a la base de datos MariaDB.
 * Permite alternar fácilmente entre el entorno de Casa y Clase.
 */

if (date_default_timezone_get()!="Europe/Madrid") date_default_timezone_set("Europe/Madrid");

// define('PASSWORD', "paso");

// CONF EXPLOTACION

define('HOST', "mysql:host=localhost;dbname=DBJRODWESProyectoTema4");
define('USER', "userJRODWESProyectoTema4");
define('PASSWORD', "EcL3o3u6qepkH!u!");


// CONF CLASE

// define('HOST', "mysql:host=daw200.local.ieslossauces.es;dbname=DBJRODWESProyectoTema4");
// define('SERVER', "daw200.local.ieslossauces.es");
// define('USER', "userJRODWESProyectoTema4");



// CONF CASA

// define('HOST', "mysql:host=192.168.1.108;dbname=DBJRODWESProyectoTema4");
// define('SERVER', "192.168.1.108");
// define('USER', "adminsql");

?>