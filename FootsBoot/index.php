<?php
// Always start the session at the very top of pages that need it
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foot's Boot - Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <h1>Foot's Boot</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="cart.php">Cart</a></li>
                    <li><span style="color: #d35400; font-weight: bold;">Welcome, <?php echo $_SESSION['first_name']; ?>!</span></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.html">Login / Register</a></li>
                <?php endif; ?>
                
            </ul>
        </nav>
    </header>

    <main>
        <h2>Welcome to Foot's Boot</h2>
        <p>Your premium destination for high-quality leather footwear.</p>
    </main>

    <footer>
        <p>&copy; 2026 Foot's Boot.</p>
        <a href="privacy.php">Privacy Policy</a>
    </footer>

</body>
</html>