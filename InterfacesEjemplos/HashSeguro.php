<?php
require_once 'HashManager.php';

class HashSeguro implements HashManager {

    public function generarHash(string $password, string $algoritmo = 'default'): string {
        $opciones = [];

        // Si se elige bcrypt, puedes establecer el "coste"
        if ($algoritmo === PASSWORD_BCRYPT) {
            $opciones = ['cost' => 10]; // Puedes ajustar este valor
        }

        return password_hash($password, $algoritmo, $opciones);
    }

    public function verificarHash(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }
}
?>