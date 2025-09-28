<?php

// Definimos la interfaz
interface Saludable {
    public function saludar();
}

// Clase que implementa la interfaz
class Persona implements Saludable {
    public function saludar() {
        echo "¡Hola! Soy una persona.\n";
    }
}

// Otra clase que también implementa la interfaz
class Robot implements Saludable {
    public function saludar() {
        echo "Beep boop... saludo activado.\n";
    }
}
// Uso
$p = new Persona();
$p->saludar(); // ¡Hola! Soy una persona.

$r = new Robot();
$r->saludar(); // Beep boop... saludo activado.
?>