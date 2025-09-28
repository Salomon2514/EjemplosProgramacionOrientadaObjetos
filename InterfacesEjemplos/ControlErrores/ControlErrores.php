<?php
include('ManejadorErrores.php');

class ControlErrores implements ManejadorErrores {
    private string $archivoLog;

    public function __construct(string $archivo = 'errores.log') {
        $this->archivoLog = $archivo;
    }

    public function registrarEvento(
        string $severidad,
        string $usuario,
        string $resultado,
        string $descripcion
    ): void {
        $fecha = date('Y-m-d H:i:s');
        $log = "[$fecha] [$severidad] Usuario: $usuario | Resultado: $resultado | $descripcion" . PHP_EOL;
        file_put_contents($this->archivoLog, $log, FILE_APPEND);
    }
}
?>