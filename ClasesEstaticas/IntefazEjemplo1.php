<?php
// Definimos la interfaz
interface Autenticable {
    public function autenticar($usuario, $clave);
}
// Autenticación tradicional con usuario y contraseña
class AutenticacionPassword implements Autenticable {
    public function autenticar($usuario, $clave) {
        // Simulando validación
        if ($usuario === "admin" && $clave === "1234") {
            echo "Autenticación por contraseña exitosa.\n";
        } else {
            echo "Credenciales inválidas.\n";
        }
    }
}
// Autenticación por huella digital (simulada)
class AutenticacionHuella implements Autenticable {
    public function autenticar($usuario, $clave) {
        // En la vida real, aquí se validaría la huella
        echo "Huella digital validada para el usuario $usuario.\n";
    }
}

// Uso
function iniciarSesion(Autenticable $metodo, $usuario, $clave) {
    $metodo->autenticar($usuario, $clave);
}

// Pruebas
iniciarSesion(new AutenticacionPassword(), "admin", "1234");
iniciarSesion(new AutenticacionHuella(), "admin", "huella_simulada");

?>