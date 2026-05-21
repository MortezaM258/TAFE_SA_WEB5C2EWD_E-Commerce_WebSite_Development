<?php
class Product {
    var $product_id;
    var $product_name;
    var $size; 
    var $qty;
    var $unit_price;
	
    function get_product_cost() {
        return $this->qty * $this->unit_price;
    }
	

    function __construct($product_id, $product_name, $size, $qty, $unit_price) {
        $this->product_id = $product_id;
        $this->product_name = $product_name;
        $this->size = $size;
        $this->qty = $qty;
        $this->unit_price = $unit_price;
    }

    function get_product_id() { return $this->product_id; }
    function get_product_name() { return $this->product_name; }
    function get_size() { return $this->size; } 
    function get_qty() { return $this->qty; }
    function get_unit_price() { return $this->unit_price; }
}

class Cart {
    var $products;
    var $depth;

    function __construct() {
        $this->products = array();
        $this->depth = 0;
    }

    function add_product($product) {
        $this->products[$this->depth] = $product;
        $this->depth++;
    }

    function delete_product($product_no) {
        unset($this->products[$product_no]);
		$this->products = array_values($this->products);
		$this->depth--;
    }

    function get_depth() { return $this->depth; }
    function get_product($product_no) { return $this->products[$product_no]; }

    // Search for a product based on both ID and size simultaneously
    function find_product_by_id_and_size($product_id, $size) {
        for ($i = 0; $i < $this->depth; $i++) {
            if ($this->products[$i]->get_product_id() == $product_id && $this->products[$i]->get_size() == $size) {
                return $i; 
            }
        }
        return -1; 
    }

    function update_product_quantity($product_index, $new_qty) {
        if ($product_index >= 0 && $product_index < $this->depth) {
            $this->products[$product_index]->qty += $new_qty;
            return true;
        }
        return false;
    }
}
?>