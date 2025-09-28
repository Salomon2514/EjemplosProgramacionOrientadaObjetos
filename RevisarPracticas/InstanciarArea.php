<?PHP

class Triangulo{
	

	public float $Base;
	public float $Altura;

	public function  setData($Base, $Altura){

	 $this->Base = $Base;
	 $this->Altura = $Altura;

	}

	public function calcularArea(){

	$Area = ($this->Base * $this->Altura)/2;
	return $Area;
	}

	
}


?>
