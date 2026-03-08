
<?php

function fibonacci($n) {
    if ($n <= 0) return;
    if ($n >= 1) echo "0";
    if ($n >= 2) echo ", 1";

    $a = 0;
    $b = 1;

    for ($i = 3; $i <= $n; $i++) {
        $c = $a + $b;
        echo ", $c";
        $a = $b;
        $b = $c;
    }
    echo "\n";
}

fibonacci(3); // 0, 1, 1, 2, 3, 5, 8, 13

?>