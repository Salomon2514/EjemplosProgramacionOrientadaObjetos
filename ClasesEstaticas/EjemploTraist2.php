<?PHP

trait Andaluz {

    public function saludar(){
        print "Que pasa Quillo!";
    }
    public function despedir(){
        print "ta' luego";
    }
}

trait Vasco {

 public function saludar(){
    print "kaixo";
 }
 public  function despedir(){
    print "Agur";
 }
}


/*Significado: Si ambos Traits tienen un método saludar(), 
la clase Persona utilizará la implementación de Andaluz::saludar() 
y descartará (insteadOf) la implementación de Vasco::saludar().*/
class Persona {

    use Andaluz, Vasco {
        Andaluz::saludar insteadOf Vasco; //Preferimos el método de saludar de andaluz
        Vasco::despedir insteadOf Andaluz; //Preferimos el método despedir de Vasco
       
        Andaluz::despedir as decirAdioz;
    }
}

$person = new Persona();
$person->saludar(); //Que pasa Quillo
echo "<br>";
$person->despedir(); //Agur
echo "<br>";
$person->decirAdioz(); ////Ta luego.

?>