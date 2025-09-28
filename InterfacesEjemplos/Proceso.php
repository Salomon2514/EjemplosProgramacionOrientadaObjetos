<?php
require_once 'HashSeguro.php';

$hashManager = new HashSeguro();

$password = "miclave123";

// Usar Blowfish (bcrypt)
$hash = $hashManager->generarHash($password, PASSWORD_BCRYPT);

echo "Hash generado con bcrypt:\n" . $hash;
echo "<br>";

$verificado = $hashManager->verificarHash("miclave123", $hash);
echo $verificado ? "\n✅ Verificado correctamente." : "\n❌ Falló la verificación.";
?>