<?php
require_once('conn_productdb.php');
$product_id = filter_var($_POST["product_id"]);

$query = "DELETE FROM products WHERE product_id = ?";

try
{

    // Compile the query
    $stmt = $mysqli->prepare($query);

    // Bind the parameter - to avoid sql injection
    $stmt->bind_param("s", $product_id);

    // Execute the query
    $stmt->execute();

    if ($stmt->affected_rows > 0) 
    {
        echo "Product deleted successfully.";
        echo "<br> <a href='display_products.php'>Display Products</a>";
    } 
    else 
    {
        echo "Unable to delete the product.";
    }
}


catch (Exception $ex) 
{
    $mysqli->close();
    exit("Error executing the query");
}

$mysqli->close();


?>  