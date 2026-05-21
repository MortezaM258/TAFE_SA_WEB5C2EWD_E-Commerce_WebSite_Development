<?php
/*
 * Processes the addition of a product to the shopping cart.
 * Handles existing sessions, retrieves product details from the database,
 * and updates quantities if the same product (and size) is added again.
 */

session_start();
include 'cart.php';
require_once('db_connect.php'); 

if (isset($_POST['add'])) {
    
    // Retrieve inputs from the submitted form
    $product_id = $_POST['product_id'];
    $qty = $_POST['qty'];
    $size = $_POST['size'];

    // Fetch the product name and price from the database
    $query = "SELECT product_name, price FROM products WHERE product_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $product_name = $row['product_name'];
        $unit_price = $row['price'];

        // Initialize the cart object and counter if they do not exist in the session
        if (!isset($_SESSION['cart'])) {
            $cart = new Cart();
            $_SESSION['counter'] = 0;
        } else {
            // Unserialize the existing cart object from the session
            $cart = unserialize($_SESSION['cart']);
        }

        $counter = $_SESSION['counter'];

        // Check if the product with the EXACT SAME ID and SIZE already exists in the cart
        $existing_product_index = $cart->find_product_by_id_and_size($product_id, $size);

        if ($existing_product_index >= 0) {
            // If it exists, simply update the quantity of the existing item
            $cart->update_product_quantity($existing_product_index, $qty);
        } else {
            // If it does not exist, create a new Product object and add it to the cart
            $new_product = new Product($product_id, $product_name, $size, $qty, $unit_price);
            $cart->add_product($new_product);
            
            // Increment the unique item counter
            $counter++;
            $_SESSION['counter'] = $counter;
        }

        // Serialize the updated cart object and store it back in the session
        $_SESSION['cart'] = serialize($cart);
        
        // Redirect the user back to the products page
        header("Location: products.php");
        exit();
    }
}
?>