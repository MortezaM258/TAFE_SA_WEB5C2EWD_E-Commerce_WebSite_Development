<?php

//PHP Calsses
//Charecter class
class Character {

    //Properties
    private $name;
    private $age;
    private $occupation;
    private $specialPower;



    //counstractor
    public function __construct($name, $age, $occupation, $specialPower) {
        $this->name = $name;
        $this->age = $age;
        $this->occupation = $occupation;
        $this->specialPower = $specialPower;
    }

    //methods
    public function to_String() {
        return "Name: ".$this->name. ", Age :".strval($this->age).", Occupation: ".$this->occupation.", Special Power: ".$this->specialPower;
    }   
}


$char1 = new Character("Bob", 30, "Superhero", "X-ray vision");
$char2 = new Character("Sally", 21, "Superhero", "Superhuman strength");
$char3 = new Character("Jane", 26, "Arch Villain", "Mind Control");


$char_array = array($char1, $char2, $char3);

foreach ($char_array as $char) {
    echo $char->to_String() . "<br>";
}









?>