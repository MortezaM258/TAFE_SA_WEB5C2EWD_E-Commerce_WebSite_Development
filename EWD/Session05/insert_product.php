<?php
require_once('conn_productdb.php');
$product_id = filter_var($_POST["product_id"]);
$product_name = filter_var($_POST['product_name']);
$unit_price = filter_var($_POST['unit_price']);
$qty = filter_var($_POST['qty']);


$query = "INSERT INTO products (product_id, product_name, unit_price, qty) VALUES (?, ?, ?, ?)";

try
{

    // Compile the query
    $stmt = $mysqli->prepare($query);

    // Bind the parameter - to avoid sql injection
    $stmt->bind_param("ssdi", $product_id, $product_name, $unit_price, $qty);

    // Execute the query
    $stmt->execute();

    if ($stmt->affected_rows > 0) 
    {
        echo "Product inserted successfully.";
        echo "<br> <a href='display_products.php'>Display Products</a>";
    } 
    else 
    {
        echo "Unable to insert the product.";
    }
}


catch (Exception $ex) 
{
    $mysqli->close();
    exit("Error executing the query");
}

$mysqli->close();


?>  