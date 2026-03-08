<?php
function fibonacci($n) {
    if (!is_int($n) || $n < 0) {
        throw new InvalidArgumentException("El parámetro debe ser un número entero no negativo.");
    }
    if ($n === 0) {
        return [];
    }
    if ($n === 1) {
        return [0];
    }
    if ($n === 2) {
        return [0, 1];
    }
    $secuencia = [0, 1];

    for ($i = 2; $i < $n; $i++) {
        $siguiente = $secuencia[$i - 1] + $secuencia[$i - 2];
        $secuencia[] = $siguiente;
    }
    return $secuencia;
}
try {
    $cantidad = 100;

    echo "Los primeros $cantidad términos de la secuencia de Fibonacci:\n";
    echo "-----------------------------------------------------------\n";

    $fibonacci = fibonacci($cantidad);
    foreach ($fibonacci as $indice => $valor) {
        echo "Término " . ($indice + 1) . ": $valor\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>