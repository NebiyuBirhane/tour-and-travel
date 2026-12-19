<?php
session_start();
include('db.php'); // Ensure this file contains a valid database connection

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in to continue.'); window.location.href = 'login.php';</script>";
    exit();
}

$userId = $_SESSION['user_id'];
$tourId = $_POST['tour_id'] ?? null;
$startDate = $_POST['start_date'] ?? null;
$endDate = $_POST['end_date'] ?? null;
$numberOfVisitors = $_POST['number_of_visitors'] ?? null;

// Debugging output for tour ID
if (!$tourId) {
    echo "<script>alert('Error: Tour ID is missing. Please select a valid tour.');</script>";
    exit();
}

// Attempt to fetch the tour from the database
$stmt = $conn->prepare("SELECT price FROM tours WHERE tour_id = ?");
$stmt->bind_param("i", $tourId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Error: Tour not found.');</script>";
    exit();
}

$tour = $result->fetch_assoc();
$stmt->close();

// Calculate total price
$pricePerTour = $tour['price'];
$totalPrice = $pricePerTour * $numberOfVisitors;

// Insert booking details
$stmt = $conn->prepare("INSERT INTO tour_bookings (user_id, tour_id, start_date, end_date, number_of_visitors, total_price, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
$stmt->bind_param("iisssd", $userId, $tourId, $startDate, $endDate, $numberOfVisitors, $totalPrice);

if ($stmt->execute()) {
    echo "<script>alert('Booking successful.'); window.location.href='dashboard.php';</script>";
} else {
    echo "<script>alert('Error saving booking details.');</script>";
}

$stmt->close();
$conn->close();
?>