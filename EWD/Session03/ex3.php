<?php

$characters = array(
    "char1" => array("Name" => "Bob","Age" => 30,"Occupation" => "Superhero","Special Power" => "X-ray vision"    ),
    "char2" => array("Name" => "Sally","Age" => 21,"Occupation" => "Superhero","Special Power" => "Superhuman strength"),
    "char3" => array( "Name" => "Jane","Age" => 26,"Occupation" => "Arch Villain","Special Power" => "Mind Control" )
);

print_r($characters);
echo "Characters: <br>";

echo "<br>---------------------------<br>";

foreach ($characters as $key1 =>$character) {
    echo "$key1 <br>";
    foreach ($character as $key2 => $value) {
        echo "**$key2**: $value | <br>";
    }
    echo "<br>---------------------------<br>";
}
?>