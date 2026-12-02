<?php 
/**
 * Borrado de una partida
 */
include_once(dirname(__FILE__) . "/../../cabecera.php");

/**
 * Control de acceso para que solo entren usuarios registrados
 */
if(!$acceso->hayUsuario()){
    header("Location: /aplicacion/acceso/login.php");
    exit;
}

/**
 * Se recoge el id de la partida y se marca como borrada
 */
$id = isset($_REQUEST["id"])?intval($_REQUEST["id"]):0;

$conexion=conectarBD();
if($conexion !== false){
    $sentencia = $conexion->prepare("UPDATE partidas SET borrado = 1 WHERE cod_partida = ?");
    $sentencia->bind_param("i", $id);
    $sentencia->execute();
}
header("Location: /aplicacion/partidas/listarPartidas.php");
exit;