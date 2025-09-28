<?php

class Coche {

    public $color;

    public function __construct($color)
    {
        $this->color = $color;
    }
}

$miCoche = new Coche('Rojo');
echo $miCoche->color;  //Devuelve Rojo
?>