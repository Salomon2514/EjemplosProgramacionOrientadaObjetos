<?PHP
//Creación de una clase extendida en PHP
class Persona {

    //atributos 

    protected  $name;
    protected  $surname;
    protected  $age;

    public function __construct($name, $surname, $age) {

        $this->name = $name;
        $this->surname = $surname;
        $this->age = $age;

    }
    public function tellMeYourSurname(){

    echo "My surname is $this->surname";

    } //fin de function TellMeYourSurname

   

}//Fin de la clase persona

//Palabra Clave: Protected
//Accesibilidad de Protected:Desde la misma clase que declara
//Accesibilidad de Protected:Desde las clases que heredan esta clase.

class Estudiante extends Persona {

    protected $average;
    public function __construct($name , $surname, $age, $average){

        parent::__construct($name, $surname, $age);
        $this->average = $average;      
    }

    public function presentate(){
       echo "Hola, soy $this->name y soy un Docente";
    }


} //Persona




$persona1 = new Persona("Mario" , "Rossi" , 26);
$persona1->tellMeYourSurname();  //My surname is Rossi

echo "<br>";
$estudiante = new Estudiante("Giorgio" , "Verdi", 15, 85);
$estudiante->presentate();
?>