<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $tour    = $_POST['tour'];
    $startDate    = $_POST['startDate'];
    $endDate    = $_POST['endDate'];
    $notes  = $_POST['notes'];

    // Create a formatted string
    $data = "Name: $name\nEmail: $email\nPhone: $phone\nTour: $tour\nStart Date: $startDate\nEnd Date: $endDate\nNotes: $notes\n";
    $data .= "------------------------\n";

    // Save to a text file (append mode)
    $file = __DIR__ . "/bookings.txt";

    if(file_put_contents($file, $data, FILE_APPEND)) {
        echo "Booking saved successfully!";
    } else {
        echo "Error: Could not save booking. Check folder permissions.";
    }
}
?>
