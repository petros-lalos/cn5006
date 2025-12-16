<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";
$email=test_input($_POST['email']);
$pw=test_input($_POST['pw']);
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} $sql = "SELECT * FROM users WHERE email='$email' AND pw='$pw'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
        echo "id: " . $row["u_id"]. " - Name: " . $row["fname"]. " " . $row["lname"]. "<br>";
        $_SESSION['email']= $row['email'];
        $_SESSION['fname']= $row['fname'];
        $_SESSION['lname']= $row['lname'];
        $_SESSION['role']= $row['role'];
        echo "<a href=crud.php>View Records</a>";
    } } else {     echo "0 results"; } $conn->close(); ?>
