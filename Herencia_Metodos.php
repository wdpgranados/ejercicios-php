<?php

// =====================================
// Clase base: Empleado
// =====================================
class Empleado {

    protected $nombre;
    protected $salarioBase;

    public function __construct($nombre, $salarioBase) {
        $this->nombre = $nombre;
        $this->salarioBase = $salarioBase;
    }

    public function calcularSalario() {
        return $this->salarioBase;
    }

    public function getNombre() {
        return $this->nombre;
    }
}

// =====================================
// Clase hija: EmpleadoTiempoCompleto
// =====================================
class EmpleadoTiempoCompleto extends Empleado {

    private $bono;

    public function __construct($nombre, $salarioBase) {
        parent::__construct($nombre, $salarioBase);
        $this->bono = $salarioBase * 0.10;
    }

    public function calcularSalario() {
        return $this->salarioBase + $this->bono;
    }
}

// =====================================
// Clase hija: EmpleadoPorHoras
// =====================================
class EmpleadoPorHoras extends Empleado {

    private $horas;
    private $tarifaHora;

    public function __construct($nombre, $horas, $tarifaHora) {
        parent::__construct($nombre, 0);
        $this->horas = $horas;
        $this->tarifaHora = $tarifaHora;
    }

    public function calcularSalario() {
        return $this->horas * $this->tarifaHora;
    }
}

// =====================================
// Creación de objetos
// =====================================

// Array con todos los empleados
$empleados = [
    new EmpleadoTiempoCompleto("William Granados", 1500),
    new EmpleadoTiempoCompleto("Gerardo Mendoza", 2500),
    new EmpleadoTiempoCompleto("Lucía Ramírez", 3200),
    new EmpleadoTiempoCompleto("Fernando Torres", 1800),

    new EmpleadoPorHoras("Cinthia Farfan", 50, 4),
    new EmpleadoPorHoras("Robert Salas", 45, 4),
    new EmpleadoPorHoras("Ana Valdivia", 60, 5),
    new EmpleadoPorHoras("Carlos Limay", 30, 6),
];

// =====================================
// Organizar empleados por tipo
// =====================================

// Arreglo donde se almacenará solo tiempo completo
$tiempoCompleto = [];

// Arreglo donde se almacenará solo por horas
$porHoras = [];

// Clasificación de los empleados según su tipo
foreach ($empleados as $empleado) {

    // Si el empleado es instancia de EmpleadoTiempoCompleto
    if ($empleado instanceof EmpleadoTiempoCompleto) {
        $tiempoCompleto[] = $empleado;
    }

    // Si el empleado es instancia de EmpleadoPorHoras
    if ($empleado instanceof EmpleadoPorHoras) {
        $porHoras[] = $empleado;
    }
}

// =====================================
// IMPRESIÓN MEJORADA
// =====================================

// ---- EMPLEADOS TIEMPO COMPLETO ----
echo "\n========== EMPLEADOS TIEMPO COMPLETO ==========\n\n";

foreach ($tiempoCompleto as $empleado) {
    echo "Nombre: " . $empleado->getNombre() . "\n";
    echo "Salario Total: S/" . $empleado->calcularSalario() . "\n";
    echo "-----------------------------------------\n";
}

// ---- EMPLEADOS POR HORAS ----
echo "\n============== EMPLEADOS POR HORAS ==============\n\n";

foreach ($porHoras as $empleado) {
    echo "Nombre: " . $empleado->getNombre() . "\n";
    echo "Salario Total: S/" . $empleado->calcularSalario() . "\n";
    echo "-----------------------------------------\n";
}

?>
