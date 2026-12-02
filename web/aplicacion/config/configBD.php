<?php

/**
 * Conecta con la base de datos MYSQL
 * Los datos para la conexión se leen de las variables de docker-compose.yml
 * @return mysqli|false La conexión o false si no se ha podido conectar
 */
function conectarBD(): mysqli|false{
    mysqli_report(MYSQLI_REPORT_OFF);
    $conexion=new mysqli(getenv("MYSQL_HOST"), getenv("MYSQL_USER"), getenv("MYSQL_PASSWORD"),
        getenv("MYSQL_DATABASE"));
    if($conexion->connect_errno){
        return false;
    }
    $conexion->set_charset("utf8");
    return $conexion;
}
