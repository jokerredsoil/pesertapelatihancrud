<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cobacoba";
$table1 = "buku";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

?>