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
 

class Player {
    private Vehicle $vehicle;
    public function setVehicle(Vehicle $vehicle) {
        $this->vehicle = $vehicle;
    }
    public function drive() {
        $this->vehicle->startEngine();
        $this->vehicle->move();
    }
}
 
$car = new Car();
$motorcycle = new Motorcycle();
echo "<br>";
$bicycle = new Bicycle();
echo "<br>";
$player = new Player();
echo "<br>";
$player->setVehicle($car);
echo "<br>";
$player->drive(); // Starting the engine of the car with a key. Driving a car with 4 wheels
echo "<br>";

$player->setVehicle($motorcycle);
echo "<br>";
$player->drive(); // Starting the engine of the motorcycle with a kick. Driving a motorcycle with 2 wheels

/*Arrancar el motor de la motocicleta....
Conducir una motocicleta de dos ruedas.*/

echo "<br><br>";
?>