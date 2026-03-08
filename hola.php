
<?php
/*
BÁSICO
echo "hola php";
----------------------------------------
/*
VARIABLES Y CONDICIONALES
$nombre = "Juan";
$edad = 25;

if ($edad >=18){
    echo "$nombre es mayor de edad.";
}else {
    echo "$nombre es menor de edad.";
}
?>
----------------------------------------------------
*/
/*
FUNCIONES
function saludar($nombre){
    return"!Buenos días,$nombre!";
}

echo saludar("pedro");
-----------------------------------------------------
*/

$conexion = new mysqli("localhost", "usuario", "contraseña", "mibase");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$sql = "SELECT id, nombre FROM usuarios";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    while($fila = $resultado->fetch_assoc()) {
        echo "ID: " . $fila["id"]. " - Nombre: " . $fila["nombre"]. "<br>";
    }
} else {
    echo "0 resultados";
}
$conexion->close();

?>





