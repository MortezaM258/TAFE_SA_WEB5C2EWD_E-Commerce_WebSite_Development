<?php



//Session variables hold information about one single user, and are available through all pages in one application.

//When you work with an application, you open it, do some changes, and then you close it. 
//This is much like a Session. The computer knows who you are.
//It knows when you start the application and when you close it.
//But on the internet there is one problem:
//the web server does not know who you are or what you do, because the HTTP address doesn't maintain state.

//Session variables solve this problem by storing user information to be used across multiple pages (e.g. user logins, shopping carts, etc).

//By default, session variables last until the user closes the browser.

session_start();

$_SESSION["product11"] = "Laptop_Se";
$_SESSION["product22"] = "Smartphone_Se";
$_SESSION["product33"] = "Headphones_Se";

Echo "<br><br> --------------------------------------------------------------------";
//You can also store arrays in session variables. 
// The array can be as complex as you like, and can even contain objects and other arrays.
$products = array("product11" => "Laptop_Se", "product22" => "Smartphone_Se", "product33" => "Headphones_Se");
$_SESSION["products"] = $products;

print_r($_SESSION["products"] );

Echo "<br><br>";

foreach($_SESSION["products"] as $key => $value) {
    echo "Key: " . $key . " - Value: " . $value . "<br>";
}


Echo "<br><br> --------------------------------------------------------------------";

$products2 = array( "Laptop_Se",  "Smartphone_Se",  "Headphones_Se");
$_SESSION["products2"] = $products2;

print_r($_SESSION["products2"] );

Echo "<br><br>";



foreach ($_SESSION["products2"] as $value) {
    echo $value . "<br>";
}