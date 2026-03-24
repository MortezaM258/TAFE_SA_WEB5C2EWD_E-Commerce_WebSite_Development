<?php
function format_card($card_no)
{
    $formatted_no = substr($card_no, 0, 3) . '_' . substr($card_no, 3, 4) . '_' . substr($card_no, 7, 4) . '_' . substr($card_no, 11, 4);
    return $formatted_no;
}


echo format_card("1234567890123456");

?>
