<?php
class CuentaBancaria {
    private $saldo =500;
    public function depositar($monto) {
        if ($monto > 0){
            $this ->saldo += $monto;
            return "Deposito exitoso. Saldo: $this->saldo";

        }
    }

    public function getSaldo() {
        return $this->saldo;
    }

}
$cuenta = new CuentaBancaria();
echo $cuenta->depositar(100) . "\n";  
echo "Saldo actual: " . $cuenta->getSaldo() . "\n";  

?>