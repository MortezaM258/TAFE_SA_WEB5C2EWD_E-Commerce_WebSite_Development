<?php

session_start();
echo "Session id is : " . session_id() ;
echo "<br>Product 1 : " . $_SESSION['product11'] ;
echo "<br>Product 2 : " . $_SESSION['product22'] ;
echo "<br>Product 3 : " . $_SESSION['product33'] ;
?>
