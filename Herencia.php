<?php
class Animal {
    public function comer(){
        return"Esta comiendo...";
    }
}

class Perro extends Animal {
    public function ladrar(){
        return"¡Guau!";
    }
}
$perro = new Perro();
echo $perro->comer();
echo $perro->ladrar();

?>