<?php

session_start();
unset($email);  
session_destroy();
header("Location: login.html");
exit(); 