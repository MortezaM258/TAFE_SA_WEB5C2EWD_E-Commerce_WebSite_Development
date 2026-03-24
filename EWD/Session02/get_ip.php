<?php
// get ip address of a host
function get_ip_address($host) {

    if (!preg_match('/^[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $host) )
    {
        $ip = "Invalid host name format.";
        
    }
    else
    {
        $ip = gethostbyname($host);
        
    }
    return $ip;
    
}

$host = "www.google.com.au";
$ip_address = get_ip_address($host);
echo "The IP address of $host is: $ip_address<br/>";

$host2 = "www.github.com";
$ip_address2 = get_ip_address($host2);
echo "The IP address of $host2 is: $ip_address2<br/>";

$host3 = "www.dgfgdfdfgdgd.com.a1";
$ip_address3 = get_ip_address($host3);
echo "The IP address of $host3 is: $ip_address3<br/>";

