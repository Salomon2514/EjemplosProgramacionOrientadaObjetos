<?php

//Late Static Binding
//Permite hacer referencias a una clase dentro de un
//contexto de herencia estática.
//Lo que hace está funcionalidad es almacenar 

Class A{
    public static function miFuncion(){
        //Mostrará el nombre de la clase actual::
       // echo __CLASS__; 
       echo "Hola como estas estoy en A";
    } 
    public static function otraFuncion(){
        static::miFuncion();
    }
}//fin de A

Class B extends A {
    public static function miFuncion(){
        //Mostrará el nombre de clase actual::
        //echo __CLASS__;
        echo "Hola como estas estoy en B";
    }
}

B::otraFuncion(); 
?>