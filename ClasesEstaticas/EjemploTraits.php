<?php

class Coche {

    public function getMarca(){
        echo 'Renault ';
    }
}
trait Modelo {
    public function getModelo (){
        parent::getMarca();
        echo 'Clio';
    }
}
class Ventas extends Coche {
    use Modelo;
}

$miVentas = new Ventas();
$miVentas->getMarca();
$miVentas->getModelo();
?>