<?php
function contarDigitos($n) {
    // Caso especial: 0 tiene 1 dígito
    if ($n == 0) {
        return 1;
    }

    $contador = 0;

    // Si es negativo, quitamos el signo con una operación matemática
    if ($n < 0) {
        $n = -$n;  // Cambiamos el signo
    }

    // Dividimos entre 10 hasta que el número sea 0
    while ($n > 0) {
        $n = intval($n / 10);
        $contador++;
    }
    return $contador;
}
try {
    $numero = 12345;
    echo "El número $numero tiene " . contarDigitos($numero) . " dígitos.\n";

    $numeroNegativo = -987;
    echo "El número $numeroNegativo tiene " . contarDigitos($numeroNegativo) . " dígitos.\n";

    $cero = 0;
    echo "El número $cero tiene " . contarDigitos($cero) . " dígitos.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

?>