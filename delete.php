<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";
$u_id = test_input($_GET['u_id']);
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  $data = strip_tags(); 
  return $data;
}

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
$sql = "DELETE FROM users WHERE u_id='$u_id'";
if ($conn->query($sql) === TRUE) {
    //echo "Record deleted successfully";
    //Ayto einai ena sxolio!!!
    header('Location: crud.php?alert=true');
} else {    echo "Error deleting record: " . $conn->error; }
$conn->close(); ?>
