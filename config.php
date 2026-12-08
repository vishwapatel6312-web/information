<?php
$server_name = "localhost"; // Default XAMPP server name
$username = "root";         // Default XAMPP MySQL username
$password = "";             // Default XAMPP MySQL password is empty
$db_name = "Information";    
 
$conn=mysqli_connect($server_name,$username,$password,$db_name);
if(!$conn)
    {
         die("Connection Failed: " . mysqli_connect_error());
    }    
?>
