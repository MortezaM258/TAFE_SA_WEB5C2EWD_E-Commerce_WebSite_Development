<?php
// Dynamic dropdown using a for loop

function drop_down($start, $end) {
    $html = "<select name='numbers'>\n";
    
    for ($year = $start; $year <= $end; $year++) 
    {
        $html .= "<option value='$year'>$year</option>\n";
    }
    
    $html .= "</select>";
    return $html;
}

$year = date("Y");
echo($year);
echo drop_down(2020, 2030);
?>