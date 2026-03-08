<?php
function numeroEnPalabras($num) {

    $unidades = ["cero", "uno", "dos", "tres", "cuatro", "cinco", "seis", "siete", "ocho", "nueve"];
    $especiales = ["diez", "once", "doce", "trece", "catorce", "quince", "dieciséis", "diecisiete", "dieciocho", "diecinueve"];
    $decenas = ["", "", "veinte", "treinta", "cuarenta", "cincuenta", "sesenta", "setenta", "ochenta", "noventa"];
    $centenas = ["", "ciento", "doscientos", "trescientos", "cuatrocientos", "quinientos", "seiscientos", "setecientos", "ochocientos", "novecientos"];

    // Si es menor que 10
    if ($num < 10) {
        return $unidades[$num];
    }

    // Si está entre 10 y 19
    if ($num < 20) {
        return $especiales[$num - 10];
    }

    // Si está entre 20 y 99
    if ($num < 100) {
        $d = intdiv($num, 10);
        $u = $num % 10;

              if ($num == 20) return "veinte";
     
        if ($num > 20 && $num < 30) {
            $veinti = ["", "veintiuno", "veintidós", "veintitrés", "veinticuatro", "veinticinco",
                       "veintiséis", "veintisiete", "veintiocho", "veintinueve"];
            return $veinti[$u];
        }

        // Si la unidad es cero
        if ($u == 0) return $decenas[$d];

        // Se construye con "y"
        return $decenas[$d] . " y " . $unidades[$u];
    }

    // Si está entre 100 y 999
    if ($num < 1000) {
        $c = intdiv($num, 100);
        $resto = $num % 100;

        if ($num == 100) return "cien";
        if ($resto == 0) return $centenas[$c];

        return $centenas[$c] . " " . numeroEnPalabras($resto);
    }

    // Si está entre 1000 y 9999
    if ($num < 10000) {
        $m = intdiv($num, 1000);
        $resto = $num % 1000;

        $prefijo = ($m == 1) ? "mil" : $unidades[$m] . " mil";

        if ($resto == 0) return $prefijo;

        return $prefijo . " " . numeroEnPalabras($resto);
    }
    return "Número fuera de rango";
}
$numero = 125;
echo "->", numeroEnPalabras($numero) . "\n";
$numero = 145;
echo "->", numeroEnPalabras($numero) . "\n";
$numero = 1000;
echo "->", numeroEnPalabras($numero) . "\n";
$numero = 10000;
echo "->", numeroEnPalabras($numero) . "\n";

?>
