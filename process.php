<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "cv_form";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    }
    echo "Connected successfully<br>";

    //echo for single line, print_r for collection/group
    //echo "Name:" . $_POST["Name"];
    //print_r($_POST);

    $name = $_POST["Name"];
    $age = $_POST["Age"];
    $gender = $_POST["Gender"];
    $email = $_POST["Email"];
    $phone = $_POST["Phone"];
    $qualification = $_POST["Qualification"];
    $skills = $_POST["Skills"];
    $experience = $_POST["Experience"];

    $sql = "INSERT INTO profile (name, age, gender, email, phone, qualification, skills, experience) 
            VALUES ('$name', '$age', '$gender', '$email', '$phone', '$qualification', '$skills', '$experience')";

    if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
    echo "<a href='listing.php'>Go to listings</a>";
    } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
?>