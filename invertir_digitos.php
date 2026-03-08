<?php

function invertirDigitos($numero) {
    $invertido = 0;
    
    while ($numero > 0) {
        $digito = $numero % 10;       // Obtenemos el último dígito
        $invertido = $invertido * 10 + $digito; // Lo añadimos al resultado
        $numero = (int)($numero / 10); // Eliminamos el último dígito
    }
    
    return $invertido;
}

// Ejemplo de usoS
$original = 586;
$invertido = invertirDigitos($original);

echo "Número original: $original\n";
echo "Número invertido: $invertido\n";

?>
