<?php
class Cart{

    private $item_name = "";
    private $item_price = 0.00;
    private $qrt = 0 ;

    public function __construct($n ,$p, $q){
        $this->item_name = $n;
        $this->item_price = $p;
        $this->qrt = $q;
    }
    
    public function to_String(){
        return "Item Name: " . $this->item_name . "<br>" .
               "Item Price: " . $this->item_price . "<br>" .
               "Quantity: " . $this->qrt . "<br>" .
               "Total Price: " . ($this->item_price * $this->qrt) . "<br>";
    }

    public function get_total_price(){
        return $this->item_price * $this->qrt;
    }   

}

$cart_item1 = new Cart("Laptop", 999.99, 2);
$cart_item2 = new Cart("Mouse", 29.99, 3);
$cart_item3 = new Cart("Keyboard", 79.99, 1);
$cart_item4 = new Cart("Monitor", 299.99, 1);

$carts = array($cart_item1, $cart_item2, $cart_item3, $cart_item4);

$grand_total = 0.00;
foreach ($carts as $cart) {
    echo $cart->to_String()."<br>";
    echo "Item Total Price: " .number_format($cart->get_total_price(), 2) . "<br><br>";
    $grand_total += $cart->get_total_price();
}

echo "<b>"." Grand Total: " . number_format($grand_total, 2) ."</b><br>";

?>