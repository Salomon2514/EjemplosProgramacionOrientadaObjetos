<?php
//Ejemplo #1
class Rabbit {}

$rabbit = new Rabbit();

// ¿Es un objeto de la clase Rabbit?
echo ( $rabbit instanceof Rabbit ); // verdadero
echo "<br>";

//Ejemplo #2
class MyClass {}
class AnotherClass extends MyClass{}
$obj = new AnotherClass();

if($obj instanceof AnotherClass) {
  echo "The object is AnotherClass";
}

// The object is also an instance of the class it is derived from
if($obj instanceof MyClass) {
  echo "The object is MyClass<br>";
}
?>

