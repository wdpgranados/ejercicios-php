<?php //inializa php
class Persona{  //declaramos un clase llamada persona es una plantilla
    public $nombre;//propiedades(caracteristicas)
    public $edad;//propiedades(caracteristicas)
    //constructor(método especial para inicializar el objeto)
    public function __construct($nombre,$edad){
        $this->nombre = $nombre;
        $this->edad =$edad;
    }
    //método(acción que puede realizar la persona)
    public function saludar(){
        return "hola,soy " . $this->nombre." y tengo ".$this->edad . "años.";
        
    }   
}
//crear un objeto de la clase persona
$persona1 = new Persona("Ana", 25);
//usar el metodo del objeto
echo $persona1->saludar();

?>