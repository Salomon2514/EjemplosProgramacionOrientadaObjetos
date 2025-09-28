<?php

//A las propiedades estáticas no se puede 
//acceder mediante el operador ->

Class MiClase {

    public static $miEstatica = "Esta es una variable estática";
    public function mostrarMiEstatica(){

        return self::$miEstatica;
    }
}

Class MiOtraClase extends MiClase {

public function mostrarMiEstaticaDeNuevo(){

    return parent::$miEstatica;
}
}// 

echo MiClase::$miEstatica;

echo "<br><br><br>";

$miClase = new miClase;
echo $miClase->mostrarMiEstatica();
//Llamamos a el atributo (variable estática) desde un objeto
echo $miClase::$miEstatica;

echo "<br><br><br>";
//Llamamos a la variable estática desde la clase
//especificada mediante una variable

$miVariable = 'MiClase';
echo $miVariable::$miEstatica; //Devuelve...


