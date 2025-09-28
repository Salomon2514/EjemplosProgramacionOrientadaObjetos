<?php
class Coche {

    public $color = 'rojo';
    public $marca;
    private $potencia;

    public function setPotencia($potencia)
    {
        $this->potencia = $potencia;
    }
    public function getColor()
    {
        return $this->color;
    }
    public function getPotencia()
    {
        return $this->potencia;
    }
    public function getMarca()
    {
        return $this->marca;
    }
}

$miCoche = new Coche();

$miCoche->color = "Azul";
$miCoche->marca = "Audi";
$miCoche->setPotencia(120);

echo $miCoche->color;
echo "<br>";
echo $miCoche->marca;
echo "<br>";
echo $miCoche->getPotencia();
//echo $miCoche->potencia;
?>