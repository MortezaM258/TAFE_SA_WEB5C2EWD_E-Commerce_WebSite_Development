<?php
session_start();

// Save billing address from checkout form to session
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['billing_address'])) {
    $_SESSION['billing_address'] = $_POST['billing_address'];
}

// Fetch the actual total price from the session (Session 09 requirement)
$total_price = isset($_SESSION["total_price"]) ? $_SESSION["total_price"] : 0;
?>
<!DOCTYPE html>
<html>
  <head>
    <title>Foot's Boot - Payment</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <style>
        .product-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1); width: 100%; max-width: 500px; margin: 50px auto; text-align: center; }
    </style>
  </head>
  <body>
    <div class="product-container">
      <div class="product-info-container">
        <h1>Payment</h1>
        <p>Test Transaction Sandbox</p>
        <br>
        <h2 style="color: #d35400;">Total Amount: $<?php echo number_format($total_price, 2); ?></h2>
        <br>
        <script>
          // Pass the total price to JavaScript as a JSON object
          window.total_price = <?= json_encode($total_price) ?>;
        </script>
        <p>*Terms and Conditions Apply</p>
        <div id="smart-button-container">
          <div style="text-align: center;">
            <div id="paypal-button-container"></div>
          </div>
        </div>
        <script src="https://www.paypal.com/sdk/js?client-id=AUVRPHiyQHcfXH1KfjVjG3WNLS9UpnystjI9-aZeLLH8B8i4s2RW7p8ElzrQNtwLSK_mmwCuB-DN5Azy&currency=AUD" data-sdk-integration-source="button-factory"></script>
        <script type="text/javascript" src="js/script.js"></script>
      </div>
    </div>
  </body>
</html>