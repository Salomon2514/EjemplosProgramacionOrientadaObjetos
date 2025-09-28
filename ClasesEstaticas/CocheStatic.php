<?php
class Coche {
    public static $color = 'rojo';

    public function mostrarColor()
    {
        return self::$color;

    }
}
print Coche::$color;
?>
