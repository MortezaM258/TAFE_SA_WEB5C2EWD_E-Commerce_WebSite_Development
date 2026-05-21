<?php

 // Processes the checkout and saves the order to the database.
 
 

session_start();
include 'cart.php';
require_once('db_connect.php');
require_once('gen_id.php');

// Ensure user is logged in and cart exists
if (!isset($_SESSION['user_id']) || !isset($_SESSION['cart'])) {
    header("Location: products.php");
    exit();
}

$counter = isset($_SESSION['counter']) ? $_SESSION['counter'] : 0;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Foot's Boot - Order Saved</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .message-container { background: white; padding: 50px; border-radius: 10px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); width: 80%; max-width: 600px; margin: 50px auto; text-align: center; }
        .success-text { color: #27ae60; }
        .btn { padding: 10px 20px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>
<div class="message-container">

<?php
if ($counter == 0) {
    echo "<br><br><p><b>Your Shopping Cart is empty !!!</b></p>";
} else {
    // Convert the cart string to a cart object
    $cart = unserialize($_SESSION['cart']);
    $depth = $cart->get_depth();
    
    // Generate a random 6-digit order ID to fit safely in the INT column
    $order_id = rand(100000, 999999);
    
    $user_id = $_SESSION['user_id'];
    $total_price = $_SESSION['total_price'];
    $address = isset($_SESSION['billing_address']) ? $_SESSION['billing_address'] : 'No Address Provided';
    $tax = $total_price * 0.10;
    $shipping = 15.00;

    // 1. Add the record to 'orders' table
    $query_order = "INSERT INTO orders (order_id, user_id, total_amount, sales_tax, shipping_charges, shipping_address) VALUES (?, ?, ?, ?, ?, ?)";
    try {
        $stmt_order = $conn->prepare($query_order);
        // Bind parameters: i=integer, i=integer, d=double, d=double, d=double, s=string
        $stmt_order->bind_param("iiddds", $order_id, $user_id, $total_price, $tax, $shipping, $address);
        $stmt_order->execute();
    } catch(Exception $e) {
        error_log($e->getMessage());
        exit('Error inserting to orders table: ' . $e->getMessage()); 
    }	

    // 2. Add the records to 'order_items' table INCLUDING the selected size
    for ($i = 0; $i < $depth; $i++) {
        $product = $cart->get_product($i);
        
        $product_id = $product->get_product_id();
        $size = $product->get_size(); // Fetch the selected size from the product object
        $qty = $product->get_qty();
        $unit_price = $product->get_unit_price();
        
        // Updated query to include the 'size' column
        $query_details = "INSERT INTO order_items (order_id, product_id, size, quantity, unit_price) VALUES (?, ?, ?, ?, ?)";
        try {
            $stmt_details = $conn->prepare($query_details);
            // Bind parameters: i=integer, i=integer, i=integer, i=integer, d=double
            $stmt_details->bind_param("iiiid", $order_id, $product_id, $size, $qty, $unit_price);
            $stmt_details->execute();
        } catch(Exception $e) {
            error_log($e->getMessage());
            exit('Error inserting to order items table: ' . $e->getMessage()); 
        }	
    }

    // Display success message
    echo "<h1 class='success-text'>Payment Successful!</h1>";
    echo "<p><b>Order added successfully!</b></p>";
    echo "<p>Your Order ID is: <b>$order_id</b></p>";
    echo "<p>Thanks for your order. We will process it shortly.</p>";
    
    // Empty the cart
    unset($_SESSION['counter']);
    unset($_SESSION['cart']);
    unset($_SESSION['total_price']);
    unset($_SESSION['billing_address']);
    
    echo "<a href='products.php' class='btn'>Go back to Products</a>";
}

$conn->close();
?>
</div>
</body>
</html>