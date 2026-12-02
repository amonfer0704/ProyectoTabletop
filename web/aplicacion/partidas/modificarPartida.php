<?php 
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador
$barra = [
    [
        "TEXTO" => "inicio",
        "ENLACE" => "/index.php"
    ],
    [
        "TEXTO" => "partidas",
        "ENLACE" => "/aplicacion/partidas/listarPartidas.php"
    ],
    [
        "TEXTO" => "modificar partida"
    ]
];

/**
 * Control de acceso para que solo entren usuarios registrados
 */
if(!$acceso->hayUsuario()){
    header("Location: /aplicacion/acceso/login.php");
    exit;
}

/**
 * Se recoge el código de la partida de la url y se comprueba si es un número
 */
$id=isset($_REQUEST["id"])?$_REQUEST["id"]:0;
if(!validaExpresion($id, "/^[0-9]+$/", "")){
    paginaError("La partida no es válida");
    exit;
}

/**
 * Se cargan los datos de la partida desde la base de datos
 */
$conexion=conectarBD();
if($conexion===false){
    paginaError("No se ha podido conectar con la base de datos");
    exit;
}
$sentencia=$conexion->prepare("SELECT * FROM partidas 
                                WHERE cod_partida = ? AND borrado = 0");
$sentencia->bind_param("i", $id);
$sentencia->execute();
$resultado=$sentencia->get_result();
$fila=$resultado->fetch_assoc();
if($fila===null){
    paginaError("La partida no existe");
    exit;
}

/**
 * Valores del formulario
 */
$datos=[
    "juego"=>$fila["juego"],
    "lugar"=>$fila["lugar"],
    "fecha"=>$fila["fecha"],
    "hora"=>$fila["hora"],
    "plazas"=>(string) $fila["plazas"],
    "estado"=>$fila["estado"]
];
$errores=[];

/**
 * Al pulsar guardar, se recogen los datos y se validan
 * Si no hay errores, se actualiza la partida y se vuelve a la lista
 */
if(isset($_POST["guardar"])){
    $datos["juego"]=isset($_POST["juego"])?mb_trim($_POST["juego"]):"";
    if($datos["juego"]===""){
        $errores["juego"] = "El juego es obligatorio";
    }
    else if(!validaCadena($datos["juego"], 50, "")){
        $errores["juego"] = "El juego no puede tener más de 50 caracteres";
    }
    $datos["lugar"] = isset($_POST["lugar"])?mb_trim($_POST["lugar"]):"";
    if($datos["lugar"] === ""){
        $errores["lugar"] = "El lugar es obligatorio";
    }
    else if(!validaCadena($datos["lugar"], 50, "")){
        $errores["lugar"] = "El lugar no puede tener más de 50 caracteres";
    }
    $datos["fecha"] = isset($_POST["fecha"])?$_POST["fecha"]:"";
    if(!validaExpresion($datos["fecha"], "/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", "")){
        $errores["fecha"] = "La fecha no es válida";
    }
    $datos["hora"]=isset($_POST["hora"])?$_POST["hora"]:"";
    if(mb_strlen($datos["hora"]) === 5){
        $datos["hora"] = $datos["hora"] . ":00";
    }
    if(!validaHora($datos["hora"], "")){
        $errores["hora"]="La hora no es válida";
    }
    $datos["plazas"] = isset($_POST["plazas"]) ? $_POST["plazas"] : "";
    if(!validaExpresion($datos["plazas"], "/^[0-9]+$/", "")){
        $errores["plazas"] = "Las plazas deben ser un número entre 1 y 50";
    }
    else{
        $plazas = (int) $datos["plazas"];
        if(!validaEntero($plazas, 1, 50, 1)){
            $errores["plazas"] = "Las plazas deben ser un número entre 1 y 50";
        }
    }
    $datos["estado"] = isset($_POST["estado"]) ? $_POST["estado"] : "";
    if(!validaRango($datos["estado"], ESTADOS, 2)){
        $errores["estado"] = "El estado no es válido";
        $datos["estado"] = "abierta";
    }
    if(count($errores) === 0){
        $plazas = intval($datos["plazas"]);
        $sentencia = $conexion->prepare("UPDATE partidas SET juego = ?, lugar = ?, fecha = ?, hora = ?,
                                         plazas = ?, estado = ? WHERE cod_partida = ?");
        $sentencia->bind_param("ssssisi", $datos["juego"], $datos["lugar"], $datos["fecha"],
                               $datos["hora"], $plazas, $datos["estado"], $id);
        $sentencia->execute();
        header("Location: /aplicacion/partidas/listarPartidas.php");
        exit;
    }
}

//dibuja la plantilla de la vista
inicioCabecera("Modificar partida");
cabecera();
finCabecera();
inicioCuerpo("Modificar partida", $barra);
cuerpo($id, $datos, $errores);
finCuerpo();
// **********************************************************
//vista
function cabecera(): void
{}

//vista
/**
 * Muestra el formulario con los datos de la partida
 *
 * @param int $id Código de la partida
 * @param array $datos Valores del formulario
 * @param array $errores Errores de validación
 * @return void
 */
function cuerpo(int $id, array $datos, array $errores): void
{
    formulario($id, $datos, $errores);
}

/**
 * Crea el formulario de la partida y muestra los errores de cada campo
 *
 * @param int $id Código de la partida
 * @param array $datos Valores del formulario
 * @param array $errores Errores de validación
 * @return void
 */
function formulario(int $id, array $datos, array $errores): void{
    ?>
    <form action="/aplicacion/partidas/modificarPartida.php?id=<?php echo $id?>" method="POST">
        <label for="juego">Juego</label>
        <br>
        <input type="text" id="juego" name="juego" value="<?php echo $datos["juego"] ?>">
        <?php 
        if(isset($errores["juego"])){
         echo "<div class='error'>" . $errores["juego"] . "</div>";
        }
        ?>
        <br>
        <label for="lugar">Lugar</label>
        <br>
        <input type="text" id="lugar" name="lugar" value="<?php echo $datos["lugar"] ?>">
        <?php
        if(isset($errores["lugar"])){
            echo "<div class='error'>" . $errores["lugar"] . "</div>";
        }
        ?>
        <br>
        <label for="fecha">Fecha</label>
        <br>
        <input type="date" id="fecha" name="fecha" value="<?php echo $datos["fecha"] ?>">
        <?php
        if(isset($errores["fecha"])){
            echo "<div class='error'>" . $errores["fecha"] . "</div>";
        }
        ?>
        <br>
        <label for="hora">Hora</label>
        <br>
        <input type="time" id="hora" name="hora" value="<?php echo $datos["hora"] ?>">
        <?php
        if(isset($errores["hora"])){
            echo "<div class='error'>" . $errores["hora"] . "</div>";
        }
        ?>
        <br>
        <label for="plazas">Plazas</label>
        <br>
        <input type="number" id="plazas" name="plazas" value="<?php echo $datos["plazas"] ?>">
        <?php
        if(isset($errores["plazas"])){
            echo "<div class='error'>" . $errores["plazas"] . "</div>";
        }
        ?>
        <br>
        <label for="estado">Estado</label>
        <br>
        <select id="estado" name="estado">
            <?php
            foreach(ESTADOS as $clave => $texto){
                if($clave === $datos["estado"]){
                    echo "<option value='" . $clave . "' selected>" . $texto . "</option>";
                }
                else{
                    echo "<option value='" . $clave . "'>" . $texto . "</option>";
                }
            }
            ?>
        </select>
        <?php
        if(isset($errores["estado"])){
            echo "<div class='error'>" . $errores["estado"] . "</div>";
        }
        ?>
        <br>
        <br>
        <input type="submit" name="guardar" value="Guardar cambios">
    </form>
    <?php
}