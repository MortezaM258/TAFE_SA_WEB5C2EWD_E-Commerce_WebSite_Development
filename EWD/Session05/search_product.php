<?php
require_once('conn_productdb.php');

$search_term = filter_var($_POST['product_name'], FILTER_SANITIZE_STRING);

$query = "SELECT * FROM products WHERE product_name LIKE ? or product_id LIKE ?";

try
{

    // Compile the query
    $stmt = $mysqli->prepare($query);

    // Bind the parameter - to avoid sql injection
    $search_term = '%' . $search_term . '%'; // Add wildcards for LIKE
    $stmt->bind_param("ss", $search_term, $search_term);

    // Execute the query
    $stmt->execute();

    // Get the result set
    $result = $stmt->get_result();
    //print_r($result);

    echo '<table border="1">';

    echo '<tr>';
            echo '<th>Product ID</th>';
            echo '<th>Product Name</th>';
            echo '<th>Unit Price</th>';
            echo '<th>Quantity</th>';
    echo '</tr>';
    
    while ($row = $result->fetch_assoc()) 
    {
        
        echo '<tr>';

            echo '<td>' . $row ['product_id'] . '</td>';
            echo '<td>' . $row['product_name'] . '</td>';
            echo '<td>$' . $row['unit_price'] . '</td>';
            echo '<td>' . $row['qty'] . '</td>';
        echo '</tr>';
    }
    echo '</table>';
}

catch (Exception $ex) 
{
    $mysqli->close();
    exit("Error executing the query");
}

$mysqli->close();


?>  