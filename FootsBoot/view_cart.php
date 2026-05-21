<?php
/**
 * Displays the contents of the shopping cart.
 * Includes responsive table wrapper for mobile compatibility.
 */

session_start();
include 'cart.php';

$counter = isset($_SESSION['counter']) ? $_SESSION['counter'] : 0;
$total_price = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foot's Boot - Shopping Cart</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; padding: 15px; margin: 0; }
        .cart-container { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); width: 100%; max-width: 800px; margin: auto; text-align: center; box-sizing: border-box; }
        
        /* Responsive Table Wrapper */
        .table-wrapper { overflow-x: auto; margin-top: 20px; border-radius: 5px; box-shadow: 0 0 5px rgba(0,0,0,0.05); }
        table { width: 100%; min-width: 600px; border-collapse: collapse; }
        
        th, td { padding: 12px; border: 1px solid #e1e5e9; text-align: center; }
        th { background-color: #2c3e50; color: white; white-space: nowrap; }
        
        /* Buttons Styling */
        .btn-group { margin-top: 25px; display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; }
        .btn { display: inline-block; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; border: none; cursor: pointer; }
        .btn-checkout { background: #d35400; color: white; }
        .btn-checkout:hover { background: #e67e22; }
        .btn-back { background: #6c757d; color: white; }
        .btn-back:hover { background: #5a6268; }
        .btn-remove { background: #dc3545; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.9em; white-space: nowrap; }
        .btn-remove:hover { background: #c82333; }
    </style>
</head>
<body>

<div class="cart-container">
    <h2 style="color: #2c3e50; margin-top: 0;">Your Shopping Cart</h2>

    <?php
    // Check whether the cart is empty or not
    if ($counter == 0 || !isset($_SESSION['cart'])) {
        echo "<br><p style='font-size: 1.2em; color: #666;'><b>Your Shopping Cart is empty!</b></p><br>";
        echo "<div class='btn-group'><a href='products.php' class='btn btn-back'>Go back to products</a></div>";
    } else {
        // Unserialize the cart object from session
        $cart = unserialize($_SESSION['cart']);
        $depth = $cart->get_depth();

        // Start the responsive wrapper and table
        echo "<div class='table-wrapper'>";
        echo "<table>
              <tr>
                  <th>Product Name</th>
                  <th>Size</th>
                  <th>Quantity</th>
                  <th>Unit Price</th>
                  <th>Total</th>
                  <th>Action</th>
              </tr>";

        // Iterate through the cart items
        for ($i = 0; $i < $depth; $i++) {
            $product = $cart->get_product($i);
            
            $product_id = $product->get_product_id();
            $product_name = $product->get_product_name();
            $size = $product->get_size();
            $qty = $product->get_qty();
            $unit_price = $product->get_unit_price();
            
            // Calculate item total cost
            $item_total = $qty * $unit_price;
            $total_price = $total_price + $item_total;

            echo "<tr>
                    <td style='font-weight: bold;'>" . htmlspecialchars($product_name) . "</td>
                    <td><b style='color: #2c3e50;'>$size</b></td>
                    <td>$qty</td>
                    <td>$" . number_format($unit_price, 2) . "</td>
                    <td style='color: #27ae60; font-weight: bold;'>$" . number_format($item_total, 2) . "</td>
                    <td><a href='remove_from_cart.php?index=$i' class='btn-remove'>Remove</a></td>
                  </tr>";
        }

        // Store the final calculated total price back into the session
        $_SESSION["total_price"] = $total_price;

        echo "<tr style='font-weight: bold; background-color: #f8f9fa;'>
                <td colspan='4' style='text-align: right;'>Total Price:</td>
                <td colspan='2' style='color: #d35400; font-size: 1.1em;'>$" . number_format($total_price, 2) . "</td>
              </tr>";
        echo "</table>";
        echo "</div>"; // End responsive wrapper

        // Action Buttons
        echo "<div class='btn-group'>
                <a href='products.php' class='btn btn-back'>Go Back to Products</a>
                <a href='checkout.php' class='btn btn-checkout'>Proceed to Checkout</a>
              </div>";
    }
    ?>
</div>

</body>
</html>