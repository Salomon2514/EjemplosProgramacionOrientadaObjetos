<?PHP
class Animal {
    public function __construct(
        public string $name,
        public int $age,
        public string $color
    )
    {
    }
    public function eat(): void {
        echo $this->name . " is eating";
    }
    public function sleep(): void {
        echo $this->name . " is sleeping";
    }
}

class Dog extends Animal {
    //ladra
    public function bark():void {
        echo $this->name . " is barking";
    }
}
class Cat extends Animal {
    //mauya
    public function meow():void {
        echo $this->name . " is meowing";
    }
}
 
$dog = new Dog("Rex", 5, "Brown");
$dog->eat(); // Rex is eating}
echo "<br>";
$dog->bark(); // Rex is barking
echo "<br>";
$dog->sleep(); // Rex is sleeping
echo "<br><br>";
$cat = new Cat("Tom", 3, "White");
$cat->eat(); // Tom is eating
echo "<br>";
$cat->meow(); // Tom is meowing
echo "<br>";
$cat->sleep(); // Tom is sleeping

?>