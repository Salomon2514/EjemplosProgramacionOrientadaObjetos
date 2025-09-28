<?php
//Severidad: Nivel del error: INFO, WARNING, ERROR, CRITICAL, etc.

interface ManejadorErrores {
    public function registrarEvento(
        string $severidad,
        string $usuario,
        string $resultado,
        string $descripcion
    ): void;
}
?>