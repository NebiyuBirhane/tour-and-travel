<?php
session_start();
include('db.php'); // Include your database connection

// Check if the payment was successful
if (isset($_GET['tx_ref'])) {
    $tx_ref = $_GET['tx_ref'];

    // Fetch booking details based on the tx_ref
    $stmt = $conn->prepare("SELECT * FROM car_bookings WHERE tx_ref = ?");
    $stmt->bind_param("s", $tx_ref);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($booking) {
        // Display success message and booking details
        echo "<h2>Payment Successful!</h2>";
        echo "<p>Thank you for your payment. Here are your booking details:</p>";
        echo "<ul>";
        echo "<li>Car ID: " . htmlspecialchars($booking['car_id']) . "</li>";
        echo "<li>Pickup Location: " . htmlspecialchars($booking['pickup_location']) . "</li>";
        echo "<li>Drop-off Location: " . htmlspecialchars($booking['dropoff_location']) . "</li>";
        echo "<li>Start Date: " . htmlspecialchars($booking['start_date']) . "</li>";
        echo "<li>End Date: " . htmlspecialchars($booking['end_date']) . "</li>";
        echo "<li>Total Price: " . htmlspecialchars($booking['total_price']) . " ETB</li>";
        echo "</ul>";
    } else {
        echo "<p>No booking found for this transaction.</p>";
    }
} else {
    echo "<p>Invalid transaction reference.</p>";
}

// Close the database connection
$conn->close();
?>