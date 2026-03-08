<?php

class MatematicaDiscreta {

    // Función auxiliar para calcular el factorial (n!)
    private function factorial($n) {
        if ($n <= 1) return 1;
        $resultado = 1;
        for ($i = 2; $i <= $n; $i++) {
            $resultado *= $i;
        }
        return $resultado;
    }

    // Función para calcular combinaciones: C(n, k)
    public function combinacion($n, $k) {
        if ($k < 0 || $k > $n) return 0;
        return $this->factorial($n) / ($this->factorial($k) * $this->factorial($n - $k));
    }

    // Muestra el Triángulo de Pascal con formato de texto
    public function generarTriangulo($filas) {
        echo "\n--- TRIANGULO DE PASCAL ($filas filas) ---\n\n";

        for ($i = 0; $i < $filas; $i++) {
            // Espaciado para dar forma de pirámide (simple)
            // Se imprimen espacios en blanco basándose en la fila actual
            echo str_repeat("  ", $filas - $i);

            for ($j = 0; $j <= $i; $j++) {
                $valor = $this->combinacion($i, $j);
                // str_pad ayuda a que los números se alineen mejor si tienen más de 1 dígito
                echo str_pad($valor, 4, " ", STR_PAD_BOTH);
            }
            echo PHP_EOL; // Salto de línea
        }
        echo "\n";
    }

    // Muestra el Binomio de Newton en formato texto (ej: x^2)
    public function expandirBinomio($varA, $varB, $n) {
        echo "--- EXPANSION DE BINOMIO: ($varA + $varB)^$n ---\n";
        
        $resultado = "";

        for ($k = 0; $k <= $n; $k++) {
            $coef = $this->combinacion($n, $k);
            $expA = $n - $k;
            $expB = $k;

            // Construcción del término actual
            $termino = "";

            // 1. Manejo del Coeficiente
            // Solo mostramos el número si es mayor a 1 o si es el único valor (caso 1+1)
            if ($coef != 1 || ($expA == 0 && $expB == 0)) {
                $termino .= $coef;
            }

            // 2. Variable A
            if ($expA > 0) {
                $termino .= $varA;
                if ($expA > 1) $termino .= "^" . $expA;
            }

            // 3. Variable B
            if ($expB > 0) {
                $termino .= $varB;
                if ($expB > 1) $termino .= "^" . $expB;
            }

            // Si el término quedó vacío (caso coeficiente 1 oculto y variables ^0), forzamos '1'
            if ($termino == "") $termino = "1";

            // Añadir al string final
            $resultado .= $termino;

            // Añadir signo '+' si no es el último término
            if ($k < $n) {
                $resultado .= " + ";
            }
        }

        echo "Resultado: " . $resultado . "\n\n";
    }
}

// --- ZONA DE PRUEBAS ---

$app = new MatematicaDiscreta();

// 1. Generar Triángulo (8 filas para ver bien la pirámide)
$app->generarTriangulo(8);

// 2. Binomio (x + y)^3
$app->expandirBinomio("x", "y", 3);

// 3. Binomio (m + n)^5
$app->expandirBinomio("m", "n", 5);

?>
