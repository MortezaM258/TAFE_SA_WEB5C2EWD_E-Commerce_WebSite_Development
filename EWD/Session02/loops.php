<?php

// while and for loops in PHP
for ($i = 1 ; $i <=12 ; $i++) {
    echo $i." x 12 = " . ($i * 12)."<br/>";
}

//while loopsd

$i = 1;
while ($i <= 12) {
    echo $i." x 12 = " . ($i * 12)."<br/>";
    $i++;
}



//do while loops
$i = 1;
do {
    echo $i." x 12 = " . ($i * 12)."<br/>";
    $i++;
} while ($i <= 12);



for($i=10; $i>=1;$i-=3)
    {
        echo $i."<br/>";
    }
?>
