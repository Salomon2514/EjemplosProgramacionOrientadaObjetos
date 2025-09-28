<?PHP
abstract class Vehicle {
    abstract public function start(): void;
    abstract public function stop(): void;
    public function refuel(): void {
        // Refueling process for vehicles
    }
}
class Car extends Vehicle {
    public function start(): void {
        echo "Starting the engine of the car with a key.";
    }
    public function stop(): void {
        echo "Stopping the engine of the car.";
    }
}
class Motorcycle extends Vehicle {
    public function start(): void {
        echo "Starting the engine of the motorcycle with a kick.";
    }
    public function stop(): void {
        echo "Stopping the engine of the motorcycle.";
    }
}
class Bicycle extends Vehicle {
    public function start(): void {
        echo "Bicycles don't have engines. Just pedal.";
    }
    public function stop(): void {
        echo "Stopping the bicycle.";
    }
}

$Bici = new Bicycle();
$Bici->start();
$Bici->stop();

?>