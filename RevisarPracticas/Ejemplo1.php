<?PHP
/**
Definición de MyClass
**/

class myClass 
{

 	public $public = "Publica";
	protected $protected = "protected";
	private $private = "private";


	function printHello(){
		echo $this->public;
		echo $this->protected;
		echo $this->private;

	}


}


$obj = new myClass();

echo $obj->public;
echo $obj->protected;
echo $obj->private;

echo $obj->printHello();

?>