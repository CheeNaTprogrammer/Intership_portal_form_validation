<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "internship_db"
);

$email = $_GET['email'];

$stmt = $conn->prepare(
    "SELECT email FROM students WHERE email=?"
);

$stmt->bind_param("s", $email);

$stmt->execute();

$stmt->store_result();

if ($stmt->num_rows > 0) {

    echo "<span style='color:red'>
          Email already exists
          </span>";

} else {

    echo "<span style='color:green'>
          Email available
          </span>";

}

$stmt->close();
$conn->close();

?>
