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

$sql = "SELECT * FROM profile";
$result = $conn->query($sql);

echo "<h1>All Submitted CVs</h1>";

{
  // output data of each row
  echo "<table>";
  echo "<tr> <th>ID</th>  <th>Name</th>  <th>Email</th> <th>Get CV</th> </tr>"  ;

  while($row = $result->fetch_assoc()) {
        echo "<tr>";
            echo "<td>".$row["id"]."</td>";
            echo "<td>".$row["name"]."</td>";
            echo "<td>".$row["email"]."</td>";
            echo "<td><a href='detail.php?id=".$row["id"]."'>View CV</a></td>";
        echo "</tr>";
     }
    echo "</table>";

}
?>