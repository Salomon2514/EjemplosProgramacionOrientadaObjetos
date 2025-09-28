<?php
// Clase base Rectangulo
class Rectangulo {
    protected $longitud;
    protected $anchura;

    public function __construct($longitud, $anchura) {
        $this->longitud = $longitud;
        $this->anchura = $anchura;
    }

    public function getLongitud() {
        return $this->longitud;
    }

    public function getAnchura() {
        return $this->anchura;
    }

    public function calcularArea() {
        return $this->longitud * $this->anchura;
    }
    public function calcularPerimetro() {
        return $this->longitud * $this->anchura;
    }
    
    public function calcularDiagonal() {
        return $this->longitud * $this->anchura;
    }
}


// Clase derivada Caja
//Caja hereda Rectángulo
class Caja extends Rectangulo {
    private $profundidad;

    public function __construct($longitud, $anchura, $profundidad) {
        parent::__construct($longitud, $anchura);
        $this->profundidad = $profundidad;
    }

    public function getProfundidad() {
        return $this->profundidad;
    }

    public function calcularVolumen() {
        return $this->longitud * $this->anchura * $this->profundidad;
    }
}

// Ejemplo de uso
$caja = new Caja(10, 5, 4);
echo "Volumen de la caja: " . $caja->calcularVolumen(); // Salida: 200
?>