<?php
session_start();
include 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user information
$userId = $_SESSION['user_id'];
$query = "SELECT name, email FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Fetch booking history
$queryBookings = "
    SELECT b.booking_id, b.tour_id, b.car_id, b.start_date, b.end_date, b.total_price, t.tour_name, c.car_name 
    FROM bookings b 
    LEFT JOIN tours t ON b.tour_id = t.tour_id 
    LEFT JOIN cars c ON b.car_id = c.car_id 
    WHERE b.user_id = ?";
$stmtBookings = $conn->prepare($queryBookings);
$stmtBookings->bind_param("i", $userId);
$stmtBookings->execute();
$bookings = $stmtBookings->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Hawelti Tour & Car Rent</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css"> <!-- Your custom CSS file -->
    <style>
        /* Add custom styles for the dashboard */
        .container {
            margin-top: 30px;
        }
        .card {
            margin-bottom: 20px;
            height: 100%;
        }
        .btn {
            width: 100%; /* Ensure buttons take full width */
            margin-top: 10px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logout-btn {
            width: auto; /* Make logout button size auto */
            margin-left: 15px; /* Add some margin for spacing */
        }
    </style>
</head>

<body>
    

    <div class="container">
        <div class="header">
            <h2>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>
            <a href="logout.php" class="btn btn-primary logout-btn">Logout</a> <!-- Adjusted size -->
        </div>

        <h4 class="text-center">We are Happy for Having You!!!</h4>
        <div class="row">
            <!-- View Tours -->
            <div class="col-md-4">
                <div class="card text-white bg-primary">
                    <div class="card-header">View Tours</div>
                    <div class="card-body">
                        <h5 class="card-title">Explore our tour packages</h5>
                        <a href="tours.php" class="btn btn-light">View Tours</a>
                    </div>
                </div>
            </div>

            <!-- View Cars -->
            <div class="col-md-4">
                <div class="card text-white bg-success">
                    <div class="card-header">View Cars</div>
                    <div class="card-body">
                        <h5 class="card-title">Rent a car for your journey</h5>
                        <a href="cars.php" class="btn btn-light">View Cars</a>
                    </div>
                </div>
            </div>

            <!-- Booking History -->
            <div class="col-md-4">
                <div class="card text-white bg-warning">
                    <div class="card-header">Booking History</div>
                    <div class="card-body">
                        <h5 class="card-title">Check your booking history</h5>
                        <a href="booking_history.php" class="btn btn-light">View Bookings</a>
                        <div id="bookingHistory" class="collapse mt-3">
                            <ul class="list-group">
                                <?php while ($booking = $bookings->fetch_assoc()): ?>
                                    <li class="list-group-item">
                                        <?php echo isset($booking['tour_name']) ? htmlspecialchars($booking['tour_name']) : htmlspecialchars($booking['car_name']); ?> 
                                        from <?php echo htmlspecialchars($booking['start_date']); ?> to <?php echo htmlspecialchars($booking['end_date']); ?> 
                                        - Price: <?php echo htmlspecialchars($booking['total_price']); ?>
                                    </li>
                                <?php endwhile; ?>
                                <?php if ($bookings->num_rows === 0): ?>
                                    <li class="list-group-item">No bookings found.</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Update Profile -->
            <div class="col-md-4">
                <div class="card text-white bg-info">
                    <div class="card-header">Update Profile</div>
                    <div class="card-body">
                        <h5 class="card-title">Update your personal information</h5>
                        <a href="update_profile.php" class="btn btn-light">Update Profile</a>
                    </div>
                </div>
            </div>

            <!-- Give Feedback -->
            <div class="col-md-4">
                <div class="card text-white bg-primary">
                    <div class="card-header">Give Feedback</div>
                    <div class="card-body">
                        <h5 class="card-title">Share your experience with us</h5>
                        <a href="contact.php" class="btn btn-light">Give Feedback</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>