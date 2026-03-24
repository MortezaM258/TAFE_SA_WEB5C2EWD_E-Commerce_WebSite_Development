<?php

echo "<h1>Welcome to EWD</h1>";
echo "<h2>Session 01</h2>";
$first_name = "Morteza";
$last_name = "Mohammadi";

echo strtoupper($first_name) . " " . strtoupper($last_name);
echo "<br>";
echo "$first_name $last_name";
echo "<br><br><br>";

//Arithemic Operators
$num1 = 10;
$num2 = 5;  
$addition = $num1 + $num2; // Addition
$subtraction = $num1 - $num2; // Subtraction
$multiplication = $num1 * $num2; // Multiplication
$division = $num1 / $num2; // Division
$modulus = $num1 % $num2; // Modulus
$exponentiation = $num1 ** $num2; // Exponentiation

echo "Addition of $num1 and $num2 is: <b>$addition</b><br>";
echo "Subtraction of $num1 and $num2 is: <b>$subtraction</b><br>";
echo "Multiplication of $num1 and $num2 is: <b>$multiplication</b><br>";
echo "Division of $num1 and $num2 is: <b>$division</b><br>";
echo "Modulus of $num1 and $num2 is: <b>$modulus</b><br>";
echo "Exponentiation of $num1 and $num2 is: <b>$exponentiation</b><br>";


echo "<br><br><br>";

$price = 12;
$qty = 2;
define("RATE", 0.1); 
$total_price = $price * $qty;
$discount_price = $total_price - ($total_price * RATE);
echo "Total Price: <b>$total_price</b><br>";
echo "Discount Price: <b>" . number_format($discount_price, 2) . "</b><br>";  

?>
