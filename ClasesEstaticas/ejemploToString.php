<?php
class Student 
{  protected $name;
   protected $age;
public function getName(){
    return $this->name;
}
public function getAge(){
    return $this->age;
}
private function setName($name){
     $this->name = $name;
}
private function setAge($age){
    $this->age = $age;
}
public function __construct($name, $age) {
    $this->setName($name);
    $this->setAge($age);
}
public function __toString(){
    return "hello ". $this->getName(). " my age is ". $this->getAge();
}
}
$obj = new Student("Sajib", 23);
echo $obj;