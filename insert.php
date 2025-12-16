<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";
$fname = test_input($_POST['fname']);
$lname = test_input($_POST['lname']);
$email = test_input($_POST['email']);
$pw = test_input($_POST['pw']);
$role = "student";
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
$sql = "INSERT INTO users (fname, lname, email, pw, role)
VALUES ('$fname', '$lname', '$email', '$pw', '$role')";
if ($conn->query($sql) === TRUE) {
    //echo "New record created successfully";
    header('Location: crud.php?alert=true');
} else {    echo "Error: " . $sql . "<br>" . $conn->error; } $conn->close(); ?>
