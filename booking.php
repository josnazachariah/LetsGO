<?php
include 'db.php';  // connect to database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname     = $_POST['fullname'];
    $email        = $_POST['email'];
    $phone        = $_POST['phone'];
    $destination  = $_POST['destination'];
    $checkin_date = $_POST['checkin_date'];
    $checkout_date= $_POST['checkout_date'];
    $guests       = $_POST['guests'];

    $sql = "INSERT INTO booking_details 
            (fullname, email, phone, destination, checkin_date, checkout_date, guests)
            VALUES ('$fullname', '$email', '$phone', '$destination', '$checkin_date', '$checkout_date', '$guests')";

    if ($conn->query($sql) === TRUE) {
        echo "Booking details saved successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
