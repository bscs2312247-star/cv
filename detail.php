<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname="cv_form";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM profile where id = ".$_GET["id"];
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();

  echo "<div style='width:600px; margin:auto; font-family:Arial; border:1px solid #ccc; padding:20px;'>";
  echo "<h2 style='text-align:center;'>".$row['name']."'s CV</h2>";
  echo "<hr>";
  echo "<p><strong>Age:</strong> ".$row['age']."</p>";
  echo "<p><strong>Gender:</strong> ".$row['gender']."</p>";
  echo "<p><strong>Email:</strong> ".$row['email']."</p>";
  echo "<p><strong>Phone:</strong> ".$row['phone']."</p>";
  echo "<p><strong>Qualification:</strong> ".$row['qualification']."</p>";
  echo "<p><strong>Skills:</strong> ".$row['skills']."</p>";
  echo "<p><strong>Experience:</strong><br>".$row['experience']."</p>";
  echo "<hr>";
  echo "<a href='listing.php'>Back to List</a>";
  echo "</div>";
} else {
  echo "CV not found.";
}

$conn->close();
?>

