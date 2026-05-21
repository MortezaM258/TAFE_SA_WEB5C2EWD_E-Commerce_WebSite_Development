<?php
// Start the session
session_start();
include 'cart.php';

// Security check: User must be logged in to access checkout
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to proceed to checkout.'); window.location.href='login.html';</script>";
    exit();
}

// Check if the cart is empty
if (!isset($_SESSION['counter']) || $_SESSION['counter'] == 0) {
    echo "<script>alert('Your shopping cart is empty!'); window.location.href='products.php';</script>";
    exit();
}

// Unserialize the cart object from session
$cart = unserialize($_SESSION['cart']);
$depth = $cart->get_depth();

// Calculate subtotal from cart items
$subtotal = 0;
for ($i = 0; $i < $depth; $i++) {
    $product = $cart->get_product($i);
    $subtotal += $product->get_product_cost();
}

// Apply organizational financial requirements

// 10% GST calculation
$sales_tax = $subtotal * 0.10; 
// Flat rate shipping charge
$shipping_charge = 15.00;      
$grand_total = $subtotal + $sales_tax + $shipping_charge;

// Store the total amount in session for PayPal processing 
$_SESSION['total_price'] = $grand_total;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foot's Boot - Checkout</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .checkout-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); width: 85%; max-width: 900px; margin: 30px auto; display: flex; flex-wrap: wrap; gap: 20px; }
        .order-summary { flex: 1; min-width: 300px; border-right: 1px solid #eee; padding-right: 20px; }
        .payment-form { flex: 1; min-width: 300px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-submit { width: 100%; padding: 12px; background: #d35400; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: 600; cursor: pointer; }
        .btn-submit:hover { background: #e67e22; }
        .back-link { display: inline-block; margin-top: 15px; color: #2c3e50; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <header>
        <h1>Foot's Boot</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="view_cart.php">Cart</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="checkout-container">
        <div class="order-summary">
            <h2>Order Summary</h2>
            <br>
            <table>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Total</th>
                </tr>
                <?php
                for ($i = 0; $i < $depth; $i++) {
                    $product = $cart->get_product($i);
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($product->get_product_name()) . "</td>";
                    echo "<td>" . $product->get_qty() . "</td>";
                    echo "<td>\$" . number_format($product->get_product_cost(), 2) . "</td>";
                    echo "</tr>";
                }
                ?>
                <tr>
                    <td colspan="2">Subtotal:</td>
                    <td>$<?php echo number_format($subtotal, 2); ?></td>
                </tr>
                <tr>
                    <td colspan="2">GST (10%):</td>
                    <td>$<?php echo number_format($sales_tax, 2); ?></td>
                </tr>
                <tr>
                    <td colspan="2">Shipping:</td>
                    <td>$<?php echo number_format($shipping_charge, 2); ?></td>
                </tr>
                <tr style="font-weight: bold; font-size: 1.2em;">
                    <td colspan="2">Total Amount:</td>
                    <td style="color: #d35400;">$<?php echo number_format($grand_total, 2); ?></td>
                </tr>
            </table>
            <a href="view_cart.php" class="back-link">← Go back to shopping cart</a>
        </div>

        <<div class="payment-form">
            <h2>Shipping Details</h2>
            <br>
            <form action="payment.php" method="POST">
                
                <div class="form-group">
                    <label>Full Name (Receiver)</label>
                    <input type="text" name="receiver_name" required placeholder="Enter receiver's full name">
                </div>

                <div class="form-group">
                    <label>Delivery Address</label>
                    <textarea name="billing_address" rows="4" required placeholder="Enter your full delivery address here..."></textarea>
                </div>

                <button type="submit" class="btn-submit">Proceed to Payment Options</button>
            </form>
        </div>




    </div>

    <footer>
        <p>&copy; 2026 Foot's Boot.</p>
    </footer>

</body>
</html>