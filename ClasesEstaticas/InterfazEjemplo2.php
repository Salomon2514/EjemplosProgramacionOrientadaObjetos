<?PHP
//Ejemplo: Interfaz para manejo de mensajes de error.
/*Este código PHP es un ejemplo clásico de cómo se utiliza 
una Interfaz para implementar el concepto de Polimorfismo 
en la Programación Orientada a Objetos (POO).
El objetivo es tener una forma estándar de manejar o 
reportar errores, pero permitir que la manera en que 
se reportan pueda cambiar fácilmente 
(consola, web, log de archivo) sin modificar la lógica 
principal de la aplicación.*/

// Interfaz que define cómo debe manejarse un mensaje de error
//Qué es: Una interfaz (ManejadorErrores) actúa como un contrato.
//Qué hace: Declara un único método público llamado mostrarError($codigo, $mensaje)
interface ManejadorErrores {
    public function mostrarError($codigo, $mensaje);
}

// Clase para mostrar errores en consola (por ejemplo, en un script CLI)
/*
Requisito: Cualquier clase que declare que implementa esta interfaz 
(implements ManejadorErrores) está obligada a definir exactamente
 ese método con esa misma firma.
*/
class ErrorConsola implements ManejadorErrores {
    public function mostrarError($codigo, $mensaje) {
        echo "[ERROR $codigo] $mensaje\n";
    }
}

// Clase para mostrar errores en una página web (formato HTML)
class ErrorWeb implements ManejadorErrores {
    public function mostrarError($codigo, $mensaje) {
        echo "<div style='color: red; font-weight: bold;'>Error $codigo: $mensaje</div>";
    }
}

// Clase para registrar errores en un archivo de log
class ErrorLogger implements ManejadorErrores {
    public function mostrarError($codigo, $mensaje) {
        $log = date("Y-m-d H:i:s") . " | ERROR $codigo: $mensaje\n";
        file_put_contents("errores.log", $log, FILE_APPEND);
    }
}

// Función genérica que acepta cualquier manejador de errores
/*
Tipado de Parámetros: La función espera una instancia de un objeto, 
pero en lugar de pedir una clase específica (como ErrorConsola),
pide que sea de tipo ManejadorErrores
*/
function procesarError(ManejadorErrores $manejador, $codigo, $mensaje) {
    $manejador->mostrarError($codigo, $mensaje);
}

// Uso
procesarError(new ErrorConsola(), 404, "Archivo no encontrado.");
procesarError(new ErrorWeb(), 500, "Error interno del servidor.");
procesarError(new ErrorLogger(), 403, "Acceso denegado.");

/*
En resumen, el código aplica el principio de Diseño Abierto/Cerrado
(Open/Closed Principle): la función procesarError está cerrada
a modificaciones (no necesita cambiar), pero está abierta a extensiones
puedes añadir una clase ErrorSlack o ErrorEmail fácilmente sin tocar la función).
*/
?>



