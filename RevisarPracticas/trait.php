<?PHP 
trait Jetpack {

    public function volo(){
        echo "*Vuela alto en el cielo*\n";
    }
}

class Person{

    use Jetpack;
}

class Dog{

    use Jetpack;
}

$persona = new Person();
$perro = new Dog();

$persona->volo();
echo "<br>";
$perro->volo();

?>