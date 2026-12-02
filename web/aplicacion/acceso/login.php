<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador
/**
 * Barra de inicio con enlace y el último elemento sin enlace
 */
$barra = [
    [
        "TEXTO" => "inicio",
        "ENLACE" => "/index.php"
    ],
    [
        "TEXTO" => "Login",
    ]
];

/**
 * Control de acceso para que solo entren usuarios registrados
 */
if($acceso->hayUsuario()){
    header("Location: /index.php");
    exit;
}

/**
 * Variables para el formulario
 */
$usuario = "";
$contrasenia = "";
$errores = [];

/**
 * Validación del botón enviar que valida los campos usuario y contraseña
 * Si no hay errores se comprueba el usuario en la base de datos
 * y se registra en la sesión
 */
if(isset($_POST["enviar"])){
    $usuario = isset($_POST["usuario"])?mb_trim($_POST["usuario"]):"";
    if($usuario === ""){
        $errores["usuario"] = "El usuario es obligatorio";
    }
    else if(!validaCadena($usuario, 100, "")){
        $errores["usuario"] = "El usuario no puede ser tan largo";
    }

    $contrasenia = isset($_POST["contrasenia"])?$_POST["contrasenia"]:"";
    if($contrasenia === ""){
        $errores["contrasenia"] = "La contraseña es obligatoria";
    }
    else if(!validaCadena($contrasenia, 100, "")){
        $errores["contrasenia"] = "La contraseña no puede ser tan largo";
    }

    /**
     * Se busca el usuario en la tabla usuarios con una sentencia hecha
     * y se comprueba la contraseña cifrada con password_verify
     */
    if(count($errores) === 0){
        $conexion = conectarBD();
        if($conexion === false){
            $errores["login"]="No se ha podido conectar con la base de datos";
        }
        else{
            $sentencia=$conexion->prepare("SELECT * FROM usuarios WHERE nick=? AND borrado = 0");
            $sentencia->bind_param("s", $usuario);
            $sentencia->execute();
            $resultado = $sentencia->get_result();
            $fila = $resultado->fetch_assoc();

            if($fila === null || !password_verify($contrasenia, $fila["contrasenia"])){
                $errores["login"]="Usuario o contraseña incorrectos";
            }
            else{
                $acceso->registrarUsuario($fila["nick"], $fila["nombre"], [1=>true]);
                header("Location: /index.php");
                exit;
            }
        }
    }
}

/**
 * Datos para la vista, la contraseña no se devuelve al formulario
 */
$datos= ["usuario"=>$usuario];
$usuario=getenv("MYSQL_USER");

//dibuja la plantilla de la vista
inicioCabecera("Login");
cabecera();
finCabecera();
inicioCuerpo("Login", $barra);
cuerpo($datos, $errores);  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera(): void
{
    
}

//vista
/**
 * Método que muestra el formulario y los errores
 *
 * @param array $datos Datos del controlador
 * @param array $errores Errores de validación y de login
 * @return void
 */
function cuerpo(array $datos, array $errores): void
{
?>
    
<?php
    /**
     * Mostrar errores en caso de que exista algún error
     * en el login. Está en un div de clase error
     */
    if(isset($errores["login"])){
        echo "<div class='error'>" . $errores["login"] . "</div>";
    }
    formulario($datos, $errores);
}

/**
 * Método que crea el formulario y muestra los errores si los hay
 *
 * @param array $datos Datos del controlador
 * @param array $errores Errores de validación de los campos
 * @return void
 */
function formulario(array $datos, array $errores): void{
    ?>
    <form action="/aplicacion/acceso/login.php" method="post">
        <label for="usuario">Usuario</label>
        <br>
        <input type="text" id="usuario" name="usuario" value = "<?php echo $datos["usuario"]?>">
        <?php
        if(isset($errores["usuario"])){
            echo "<div class='error'>" . $errores["usuario"] . "</div>";
        }
        ?>
        <br>
        <label for="contrasenia">Contraseña</label>
        <br>
        <input type="password" id="contrasenia" name="contrasenia">
        <?php 
        if(isset($errores["contrasenia"])){
            echo "<div class='error'>" . $errores["contrasenia"] . "</div>";
        }
        ?>
        <br>
        <input type="submit" name="enviar" value="Enviar">
    </form>

    <?php
}