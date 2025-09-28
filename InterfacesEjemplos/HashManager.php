<?php
interface HashManager {
    public function generarHash(string $password, string  $algoritmo = 'default'): string;
    public function verificarHash(string $password, string $hash): bool;

}
?>

