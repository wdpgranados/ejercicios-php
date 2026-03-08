<?php
function encontrarMaximo($array) {
      // Tomamos el primer elemento como máximo inicial
      $maximo =$array[0];
    // Recorremos el array desde el segundo elemento
    for ($i = 1;$i < count($array); $i++) {

        //si encontramos un valor mayor, actualizamos
        if ($array[$i] > $maximo) {
            $maximo = $array[$i];
        }
    }
    return $maximo;
    
}    

$numeros = [150,530,522,3522,7522,1522];
    // Encontrar el máximo
    $maximo = encontrarMaximo($numeros);

    //Mostramos los números del array
    echo "Números del array: ";
    foreach ($numeros as $n) {
        echo $n . " ";
    }

    echo "\nEl valor máximo es: " . $maximo;

?>
 

