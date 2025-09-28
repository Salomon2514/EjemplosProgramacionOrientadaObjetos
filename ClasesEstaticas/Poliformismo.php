<?PHP
class Vehicle {
    public function startEngine() : void{
        echo "Starting the engine of the vehicle.";
    }
    public function move() : void{
        //Conducir un vehículo
        echo "Driving a vehicle";
    }
}
 
class Car extends Vehicle {
    public function startEngine() : void{
        echo "Starting the engine of the car with a key.";
    }
    public function move(): void {
        echo "Driving a car with 4 wheels";
    }
}
 
class Motorcycle extends Vehicle {
    public function startEngine() : void {
        echo "Starting the engine of the motorcycle with a kick.";
    }
    public function move() : void {
        echo "Driving a motorcycle with 2 wheels";
    }
}
 
class Bicycle extends Vehicle {
    public function startEngine() : void {
        echo "Bicycles don't have engines. Just pedal.";
    }
    public function move() : void {
        echo "Driving a bicycle with 2 wheels";
    }
}
 
$car = new Car();
$car->startEngine(); // Starting the engine of the car with a key.
$car->move(); // Driving a car with 4 wheels
 echo "<br><br>";
$motorcycle = new Motorcycle();
$motorcycle->startEngine(); // Starting the engine of the motorcycle with a kick.
$motorcycle->move(); // Driving a motorcycle with 2 wheels
echo "<br><br>";
$bicycle = new Bicycle();
$bicycle->startEngine(); // Bicycles don't have engines. Just pedal.
$bicycle->move(); // Driving a bicycle with 2 wheels


echo "<br><br>";
?>