<?php
$conn = new mysqli("localhost","root","","cybercode");

if($conn->connect_error){
    die("Connection failed");
}
?>