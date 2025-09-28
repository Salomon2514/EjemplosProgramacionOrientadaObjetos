<?PHP

class Area{
	

	public $Base;
	public $Altura;

	public function __construct($Base, $Altura){

	 $this->Base = $Base;
	 $this->Altura = $Altura;

	}

	public function calcularArea(){

	$Area = ($this->Base * $this->Altura);
	return $Area;
	}
	public function mostrarArea(){

	echo "El área del triángulo es ".$this->calcularArea();
	
	}
}

//echo "Ingres la base del triángulo: ";
//$base = trim(fgets(STDIN));

//echo "Ingres la Altura del triángulo: ";
//$altura = trim(fgets(STDIN));

$miClase = new Area(2,3);
$resultado = $miClase->mostrarArea();
//echo $resultado;

?>
