<?php
/*
 * Handles the removal of a specific product from the shopping cart.
 * Updates the session cart object and the item counter.
 */

session_start();
include 'cart.php'; 

if (isset($_GET['index']) && isset($_SESSION['cart'])) {
    
    // Get the index of the item to be removed
    $index = $_GET['index'];
    
    // Unserialize the cart object from the session
    $cart = unserialize($_SESSION['cart']);
    
    // Call the delete method from the Cart class
    $cart->delete_product($index);
    
    // Serialize the updated cart and save it back to the session
    $_SESSION['cart'] = serialize($cart);
    
    // Update the counter to match the new depth of the cart
    $_SESSION['counter'] = $cart->get_depth();
}

// Redirect the user BACK to the shopping cart page
header("Location: view_cart.php");
exit();
?>