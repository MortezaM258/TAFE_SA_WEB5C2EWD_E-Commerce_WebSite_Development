<?php
session_start();
// Connect to the database server 
require_once("db_connect.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foot's Boot - Products</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .message-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); width: 80%; margin: 20px auto; text-align: center; }
        table { margin: 0 auto; width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background-color: #2c3e50; color: white; }
    </style>
</head>
<body>
    <header>
        <h1>Foot's Boot</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="view_cart.php">Cart</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.html">Login / Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <div class="message-container">
        <h1>Product Page</h1><br/>

        
        <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; padding: 10px;">
            <?php
            /*
             * Ensure database connection and fetch all available products.
             */
            require_once('db_connect.php'); 
            $query = "SELECT * FROM products";
            $result = $conn->query($query);
            
            /*
             * Iterate through products and render them as modern cards.
             */
            while ($row = $result->fetch_assoc()) {
               $product_id = $row['product_id'];
               $product_name = $row['product_name'];
               $unit_price = $row['price'];
               
               // Render each product as a responsive card
               echo "
               <form action='add_to_cart.php' method='POST' style='background: white; border: 1px solid #e1e5e9; border-radius: 12px; padding: 15px; width: 240px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; transition: transform 0.2s;'>
                   
                   <img src='images/" . $product_id . ".jpg' alt='Shoe' style='width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 12px;'>
                   
                   <h3 style='font-size: 1.1em; color: #2c3e50; margin: 10px 0; height: 45px; overflow: hidden;'>" . htmlspecialchars($product_name) . "</h3>
                   
                   <p style='color: #d35400; font-weight: bold; font-size: 1.3em; margin: 10px 0;'>\$" . number_format($unit_price, 2) . "</p>
                   
                   <div style='display: flex; justify-content: space-between; margin-bottom: 15px; gap: 10px;'>
                       <div style='flex: 1; text-align: left;'>
                           <label style='font-size: 0.85em; color: #666; display: block; margin-bottom: 3px;'>Size</label>
                           <select name='size' style='width: 100%; padding: 6px; border-radius: 6px; border: 1px solid #ccc; background: #f8f9fa;'>
                               <option value='39'>39</option>
                               <option value='40'>40</option>
                               <option value='41'>41</option>
                               <option value='42'>42</option>
                               <option value='43'>43</option>
                               <option value='44'>44</option>
                           </select>
                       </div>
                       
                       <div style='flex: 1; text-align: left;'>
                           <label style='font-size: 0.85em; color: #666; display: block; margin-bottom: 3px;'>Qty</label>
                           <input name='qty' type='number' value='1' min='1' style='width: 100%; padding: 6px; border: 1px solid #ccc; border-radius: 6px; background: #f8f9fa; box-sizing: border-box;' />
                       </div>
                   </div>
                   
                   <input type='hidden' name='product_id' value='$product_id' />
                   <input type='submit' name='add' value='Add to Cart' style='width: 100%; padding: 12px; background: #2c3e50; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 1em;' />
                   
               </form>";
            }
            ?>
        </div>

        
    </div>

    <footer>
        <p>&copy; 2026 Foot's Boot.</p>
    </footer>
</body>
</html>