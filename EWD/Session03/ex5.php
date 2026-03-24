<?php
//car class
class Car {
    //properties
    private $model;
    private $color;

    //constructor
    public function __construct($m, $c) {
        $this->model = $m;
        $this->color = $c;
    }

    //methods

    public function set_color($c) {
        $this->color = $c;
    }


    public function to_String() {
        return "Model: ".$this->model.", Color: ".$this->color;
    }
}



$car1 = new Car("BMW", "Red");
$car2 = new Car("Mercedes", "Black");

$car1->set_color("Blue");

$cars = array($car1, $car2);
foreach ($cars as $car) {
    echo $car->to_String() . "<br>";
}