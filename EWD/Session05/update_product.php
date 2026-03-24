<?php
require_once('conn_productdb.php');

// Check if the form is submitted via POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve and filter the input data
    $product_id = filter_var($_POST["product_id"]);
    $product_name = filter_var($_POST['product_name']);
    $unit_price = filter_var($_POST['unit_price']);
    $qty = filter_var($_POST['qty']);

    // Define the UPDATE query (targeting a specific product_id)
    $query = "UPDATE products SET product_name = ?, unit_price = ?, qty = ? WHERE product_id = ?";

    try {
        // Prepare the SQL statement
        $stmt = $mysqli->prepare($query);

        // Bind parameters (String, Double, Integer, String -> s d i s)
        $stmt->bind_param("sdis", $product_name, $unit_price, $qty, $product_id);

        // Execute the query
        $stmt->execute();

        // Check if any row was actually updated
        if ($stmt->affected_rows > 0) {
            echo "Product updated successfully.";
            echo "<br> <a href='display_products.php'>Display Products</a>";
        } elseif ($stmt->affected_rows == 0) {
            // This happens if the query runs perfectly, but the new data is exactly the same as the old data
            echo "No changes were made (data is the same or product not found).";
            echo "<br> <a href='display_products.php'>Display Products</a>";
        } else {
            echo "Unable to update the product.";
        }
    } catch (Exception $ex) {
        $mysqli->close();
        // Show the actual error message for easier debugging
        exit("Error executing the query: " . $ex->getMessage());
    }

    // Close the database connection
    $mysqli->close();

} else {
    // Show a message if accessed directly without form submission
    echo "Please submit the update form first.";
}
?>