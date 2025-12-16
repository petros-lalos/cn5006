<?php
session_start();
if (!isset($_SESSION['email'])){
    header('Location: login.html');
}
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
 
$(document).ready(function(){
       $("#f1").hide();
  $("#p1").click(function(){
    $("#f1").toggle();
  });
         $("#f2").hide();
  $("#p2").click(function(){
    $("#f2").toggle();
  });
});
</script>
</head>
<body>
<?php
if($_SESSION['role']=='admin'){
 echo "<button id=p1>INSERT NEW RECORD</button>";
}
?>

   
<div id="f1"><h1>INSERT NEW RECORD</h1>
            <form action="insert.php" method="post">
            <table>
                <tr><td>Fname:</td><td><input type="text" name="fname"></td></tr>
                <tr><td>Lname:</td><td><input type="text" name="lname"></td></tr>
            <tr><td>Email:</td><td><input type="email" name="email"></td></tr>
            <tr><td>Password:</td><td><input type="passwordl" name="pw"></td></tr>
            <tr><td><input type="reset"></td><td><input type="submit" value="Submit New Record"></td></tr>
            </table>
            </form>
        </div>
<p><hr></p>
<?php
if($_SESSION['role']=='admin'){
echo "<p><button id=p2>VIEW RECORDS</button></p>";
}
?>
<div id="f2">

<?php
if(isset($_GET['alert'])){
    echo "<script>alert('Changes saved successfully!');</script>";
}
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} $sql = "SELECT * FROM users";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<form method=post action=update.php>";
        echo "id: <input type=hidden name=u_id value=" . $row["u_id"]. ">" . $row["u_id"]. " - Name: <input type=text name=fname size=10 value=" . $row["fname"]. "> Fname: <input type=text name=lname size=10 value=" . $row["lname"]. "> Email: <input type=email name=email size=20 value=" . $row["email"]. ">&nbsp;&nbsp;<input type=submit value=UPDATE>&nbsp;&nbsp;<a href=delete.php?u_id=" . $row["u_id"]. "><input type=button value=DELETE></a><br>";
        echo "</form>";
    } } else {     echo "0 results"; } $conn->close(); ?>
</div>
<div>
<?php
if(isset($_GET['alert'])){
    echo "<script>alert('Changes saved successfully!');</script>";
}
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} $sql = "SELECT * FROM users";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<form method=post action=update.php>";
        echo "id: " . $row["u_id"]. " - Name: " . $row["fname"]. " Fname: " . $row["lname"]. " Email: " . $row["email"]. "<br>";
        echo "</form>";
    } } else {     echo "0 results"; } $conn->close(); ?>
</div>
</body>
</html>