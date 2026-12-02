<?php 
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador
$barra=[
    [
        "TEXTO"=>"inicio",
        "ENLACE"=>"/index.php"
    ],
    [
        "TEXTO" => "partidas"
    ]
];
/**
 * Control de acceso para que solo entren usuarios registrados
 */
if(!$acceso->hayUsuario()){
    header("Location: /index.php");
    exit;
}
$partidas=[];
$error="";
$conexion=conectarBD();
if($conexion===false){
    $error="No se ha podido conectar a la base de datos";
}
else{
    $consulta = $conexion->query("SELECT * FROM partidas WHERE borrado = 0 ORDER BY fecha");
    $partidas = $consulta->fetch_all(MYSQLI_ASSOC);
}

//dibuja la plantilla de la vista
inicioCabecera("Partidas");
cabecera();
finCabecera();
inicioCuerpo("Listado de partidas", $barra);
cuerpo($partidas, $error);
finCuerpo();
// **********************************************************
//vista
function cabecera(): void
{}

//vista
/**
 * Muestra la tabla con las partidas
 *
 * @param array $partidas Partidas leídas de la base de datos
 * @param string $error Mensaje de error si no hay conexión
 * @return void
 */
function cuerpo(array $partidas, string $error): void{
    if($error !== ""){
        echo "<div class='error'>" . $error . "</div>";
    }
    else{
        ?>
        <br>
        <table class="tabla">
            <tr>
                <th>JUEGO</th>
                <th>LUGAR</th>
                <th>FECHA</th>
                <th>HORA</th>
                <th>PLAZAS</th>
                <th>ESTADO</th>
                <th>OPERACIONES</th>
            </tr>
            <?php 
            $contador=0;
            foreach($partidas as $fila){
                $clase=($contador%2==0)?"par":"impar";
                $contador++;
                ?>
                <tr class="<?php echo $clase?>">
                    <td><?php echo $fila["juego"] ?></td>
                    <td><?php echo $fila["lugar"]?></td>
                    <td><?php echo $fila["fecha"]?></td>
                    <td><?php echo $fila["hora"]?></td>
                    <td><?php echo $fila["plazas"]?></td>
                    <td><?php echo $fila["estado"]?></td>
                    <td>
                        <a href="/aplicacion/partidas/modificarPartida.php?id=<?php echo $fila["cod_partida"]?>">
                        <img src="/imagenes/24x24/modificar.png" alt="Modificar" title="Modificar"></a>
                        <a href="/aplicacion/partidas/borrarPartida.php?id=<?php echo $fila["cod_partida"] ?>" class="borrar">
                        <img src="/imagenes/24x24/borrar.png" alt="Borrar" title="Borrar"></a>
                    </td>
                </tr>
                <?php
            }
            ?>
        </table>
        <br>
        <a href="/aplicacion/partidas/nuevaPartida.php" class="boton">
            <img src="/imagenes/16x16/nuevo.png" alt="">Nueva partida
        </a>
        <?php
    }

}