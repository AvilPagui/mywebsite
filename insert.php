<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];

    $sql = "INSERT INTO users (name, email) VALUES ('$name', '$email')";

    if ($conn->query($sql) === TRUE) {
        echo "Data saved successfully! <a href='index.html'>Go back</a>";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>
