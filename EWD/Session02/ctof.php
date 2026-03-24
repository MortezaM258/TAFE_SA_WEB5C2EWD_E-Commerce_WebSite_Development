<?php
//Celsius to Fahrenheit conversion function
function f_to_c($Fahrenheit) { // اصلاح نام در اینجا
    $Celsius = (5/9) * ($Fahrenheit - 32);
    return $Celsius;
}

echo "Fahrenheit: 32 => Celsius: " . f_to_c(32)."<br/>";
echo "Fahrenheit: 212 => Celsius: " . f_to_c(212)."<br/>";
?>