<?php
//An array Example
$websites[0] = "https://www.tafesa.edu.au/";
$websites[1] = "https://www.facebook.com/";      
$websites[2] = "https://www.flinders.edu.au/";
$websites[3] = "https://adelaideuni.edu.au/";
print_r($websites);


//for loop
for($i=0;$i<count($websites);$i++){
    echo "<a href='".$websites[$i]."'>".$websites[$i]."</a><br>";
} 

echo "--------------------------------------------------------------<br>";

//for each
foreach($websites as $website){
    echo "<a href='".$website."'>".$website."</a><br>";
}

?>