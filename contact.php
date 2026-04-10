<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact_details (name, email, message) 
            VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<h2>Thank you, $name! Your message has been sent successfully.</h2>";
        echo "<a href='contactus.html'>Go Back</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
