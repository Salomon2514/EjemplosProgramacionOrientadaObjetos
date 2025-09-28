<?php

class Coche {
    public $color;

    public function __construct($color)
    {
        $this->color = $color;
    }
}


class CocheDeLujo extends Coche {
    public $extras;

    public function __construct($color, $extras)
    {
        parent::__construct($color);
        $this->extras = $extras;
    }
}

$miCoche = new CocheDeLujo('Rojo', 'TV');
echo $miCoche->color; // Devuelve Rojo
echo $miCoche->extras; // Devuelve TV
?>