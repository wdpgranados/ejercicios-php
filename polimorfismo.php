<?php
interface Forma {
    public function calcularArea();
}

class Circulo implements Forma {
    private $radio;

    public function __construct($radio) {
        $this->radio = $radio;
        // Constructor para asignar el radio al crear el objeto
    }

    public function calcularArea() {
        return 3.14 * $this->radio * $this->radio;
    }
}

class Cuadrado implements Forma {
    private $lado;

    public function __construct($lado) {
        $this->lado = $lado;
    }

    public function calcularArea() {
        return $this->lado * $this->lado;  // Área del cuadrado
    }
}


class Triangulo implements Forma{
    private $base;
    private $altura;

    public function __construct($base,$altura){
        $this->base = $base;
        $this->altura =$altura;
    }

    public function calcularArea()
    {
        return $this->base * $this->altura /2;
    }
    
}
$circulo = new Circulo(5);
$cuadrado = new Cuadrado(4);
$triangulo = new Triangulo(2,5);

function imprimirArea(Forma $forma) {
    echo "Area: " . $forma->calcularArea() . "\n";
}

imprimirArea($circulo);
imprimirArea($cuadrado);
imprimirArea($triangulo);


?>