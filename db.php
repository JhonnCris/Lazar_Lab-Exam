<?php
$username = "root";
$password = "";
$host = "localhost";
$dbname = "hihi";

$conn = mysqli_connect($host, $username, $password, $dbname);

if(!$conn){
    die("Connection error: " .mysqli_connect_error());
}
?>

