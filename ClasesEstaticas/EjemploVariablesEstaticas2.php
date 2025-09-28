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



//Llamamos a una función que muestra la variable
//estática mediante self

$miClase = new miClase;
echo $miClase->mostrarMiEstatica();
echo "<br><br>";
$miOtraClase = new MiOtraClase;
echo $miOtraClase->mostrarMiEstaticaDeNuevo();


