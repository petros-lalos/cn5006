


<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";
$fname = test_input($_POST['fname']);
$lname = test_input($_POST['lname']);
$email = test_input($_POST['email']);
$u_id = test_input($_POST['u_id']);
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
$sql = "UPDATE users SET fname='$fname',lname='$lname',email='$email' WHERE u_id='$u_id'";
if ($conn->query($sql) === TRUE) {
    //echo "Record updated successfully";
    header('Location: crud.php?alert=true');
} else {
    echo "Error updating record: " . $conn->error;
}
$conn->close(); ?>

