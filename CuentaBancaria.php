<?php 
class CuentaBancaria {
    private $titular;
    private $saldo;

    public function __construct($titular, $saldoInicial) {
        $this->titular = $titular;
        $this->saldo = $saldoInicial;
    }

    public function depositar($monto) {
        if($monto > 0) {
            $this->saldo +=$monto;
            echo "Depósito exitoso de \$$monto.nuevo saldo: \$$this->saldo\n"; 
        } else {
            echo "El monto a despositar debe de ser mayor de cero.\n";
        }
    }
    public function retirar($monto){
        if ($monto > $this->saldo) {
            echo "Error: Fondos Insuficientes.Saldo actual: \$$this->saldo\n";
        } elseif ($monto <= 0) {
            echo "El monto a retirar debe de ser mayor que cero. \n";
        } else {
            $this->saldo -=$monto;
            echo "Retiro exitoso de \$$monto.Nuevo saldo: \$$this->saldo\n";
        }
    }
    public function mostrarSaldo() {
        echo "El saldo actual es: <b>$" . $this->saldo . "</b><br>";
        echo "---<br>";
    }
        
}

//Crear instancia y ejecutar operaciones
$miCuenta = new CuentaBancaria("Ana López", 500);

$miCuenta->depositar(250);
$miCuenta->retirar(100);
$miCuenta->retirar(1000); //Esto generá error fondos insuficientes
$miCuenta->mostrarSaldo();

?>



