<?php  //inicializamos php
     class saiyajin{
    public string $nombre="Goku";//ingresamos sus propiedades o caracteristicas
    public int $nivel_pelea=1000;//propiedades y caracteristicas
 
    public function Saludar(){
        return "hola soy ".$this->nombre;//this accede a la propiedad nombre de este objeto
        
    }

    public function NivelDePelea(){
        return $this->nombre." tiene un nivel de pelea de ".
        $this->nivel_pelea;
    }
} 

$goku = new saiyajin();
echo $goku->NivelDePelea()."\n";
echo $goku->Saludar();

 ?>

