<?php
session_start();
include('db.php'); // Include database connection

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userId = $_SESSION['user_id'] ?? null;

if (!$isLoggedIn) {
    echo "<script>alert('Please log in to continue.'); window.location.href = 'login.php';</script>";
    exit();
}

// Get form data
$carId = $_POST['car_id'];
$pickupLocation = $_POST['pickup_location'];
$dropoffLocation = $_POST['dropoff_location'];
$startDate = $_POST['start_date'];
$endDate = $_POST['end_date'];

// Validate the dates
$startDateTime = new DateTime($startDate);
$endDateTime = new DateTime($endDate);

if ($startDateTime >= $endDateTime) {
    echo "<script>alert('The start date must be earlier than the end date.'); window.history.back();</script>";
    exit();
}

// Calculate the number of days for the rental
$interval = $startDateTime->diff($endDateTime);
$numberOfDays = $interval->days;

// Fetch price per day from cars table
$stmt = $conn->prepare("SELECT price_per_day FROM cars WHERE car_id = ?");
$stmt->bind_param("i", $carId);
$stmt->execute();
$result = $stmt->get_result();
$car = $result->fetch_assoc();
$stmt->close();

if (!$car) {
    echo "Car not found!";
    exit();
}

// Calculate total price
$pricePerDay = $car['price_per_day'];
$totalPrice = $pricePerDay * $numberOfDays;

// Prepare the SQL statement to insert into the car_bookings table
$stmt = $conn->prepare("INSERT INTO car_bookings (user_id, car_id, pickup_location, dropoff_location, start_date, end_date, total_price, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
$stmt->bind_param("iissssd", $userId, $carId, $pickupLocation, $dropoffLocation, $startDate, $endDate, $totalPrice);

if ($stmt->execute()) {
    // Booking successfully saved, now prepare for Chapa payment

    // Define Chapa checkout URL
    $chapa_url = "https://api.chapa.co/v1/hosted/pay";
    
    // Define data to be sent to Chapa
    $chapa_data = [
        'amount' => $totalPrice,
        'currency' => 'ETB',
        'tx_ref' => 'TX_' . uniqid(),
        'redirect_url' => 'http://127.0.0.1/tour/payment_success.php', 
        'email' => 'GoitomHaftaycs@gmail.com', 
        'first_name' => 'Goitom',
        'last_name' => 'Haftay',
        'title' => 'Car Rental Payment',
        'description' => 'Payment for Car Rental',
        'public_key' => 'CHAPUBK_TEST-NGhwmUfzjyBwRDHrPs2uE4pHG0fOL3OA' 
    ];

    // Initialize cURL session
    $ch = curl_init($chapa_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($chapa_data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer CHASECK_TEST-9OIzF89Y0DIMBWaJoXC51bd4iUpr4h9w" // Replace with your Chapa secret key
    ]);

    // Execute the POST request to Chapa
    $response = curl_exec($ch);
    $response_data = json_decode($response, true);

    if ($response_data && isset($response_data['data']['checkout_url'])) {
        // Redirect to Chapa checkout page
        header("Location: " . $response_data['data']['checkout_url']);
        exit();
    } else {
        // Display Chapa's actual response for debugging
        echo "Error initiating payment. Response from Chapa: " . $response;
    }

    curl_close($ch);
} else {
    echo "Error saving booking details!";
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>