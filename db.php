<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "concert_booking";
$port = 3307;

$conn = new mysqli($servername,$username,$password,$database,$port);

if($conn->connect_error) {
    die ("connection failed:".$conn->connect_error);
}
 ?>