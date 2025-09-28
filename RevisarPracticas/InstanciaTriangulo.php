<?PHP
include("EjemploAreaEstudiante3.php");

$base = 1.0;
$altura = 2.0;

$triangulo = new Triangulo();

 $triangulo->setData($base, $altura);
 $area = $triangulo->calcularArea();

 echo "el área es: ".$area."<br>";

?>