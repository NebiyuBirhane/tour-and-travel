<?php
session_start();
include 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user ID
$userId = $_SESSION['user_id'];

// Fetch tour bookings
$queryTours = "
    SELECT b.booking_id, b.start_date, b.end_date, b.total_price, b.status, t.tour_name 
    FROM bookings b 
    LEFT JOIN tours t ON b.tour_id = t.tour_id 
    WHERE b.user_id = ?";
$stmtTours = $conn->prepare($queryTours);
$stmtTours->bind_param("i", $userId);
$stmtTours->execute();
$tourBookings = $stmtTours->get_result();

// Fetch car bookings
$queryCars = "
    SELECT cb.booking_id, cb.start_date, cb.end_date, cb.total_price, cb.status, c.car_name 
    FROM car_bookings cb 
    LEFT JOIN cars c ON cb.car_id = c.car_id 
    WHERE cb.user_id = ?";
$stmtCars = $conn->prepare($queryCars);
$stmtCars->bind_param("i", $userId);
$stmtCars->execute();
$carBookings = $stmtCars->get_result();

// Fetch notifications
$queryNotifications = "SELECT message, created_at FROM notifications WHERE user_id = ?";
$stmtNotifications = $conn->prepare($queryNotifications);
$stmtNotifications->bind_param("i", $userId);
$stmtNotifications->execute();
$notifications = $stmtNotifications->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking History - Hawelti Tour & Car Rent</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        h2 {
            margin-top: 30px;
            margin-bottom: 20px;
        }
        table {
            margin-bottom: 40px;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        .btn-small {
            width: auto;
            padding: 10px 15px;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center">Your Booking History</h2>

        <h4>Tours Booked:</h4>
        <?php if ($tourBookings->num_rows > 0): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Tour Name</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Total Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($tour = $tourBookings->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($tour['booking_id']); ?></td>
                            <td><?php echo htmlspecialchars($tour['tour_name']); ?></td>
                            <td><?php echo htmlspecialchars($tour['start_date']); ?></td>
                            <td><?php echo htmlspecialchars($tour['end_date']); ?></td>
                            <td><?php echo htmlspecialchars($tour['total_price']); ?></td>
                            <td><?php echo htmlspecialchars($tour['status']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No tour bookings found.</p>
        <?php endif; ?>

        <h4>Cars Booked:</h4>
        <?php if ($carBookings->num_rows > 0): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Car Name</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Total Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($car = $carBookings->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($car['booking_id']); ?></td>
                            <td><?php echo htmlspecialchars($car['car_name']); ?></td>
                            <td><?php echo htmlspecialchars($car['start_date']); ?></td>
                            <td><?php echo htmlspecialchars($car['end_date']); ?></td>
                            <td><?php echo htmlspecialchars($car['total_price']); ?></td>
                            <td><?php echo htmlspecialchars($car['status']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No car bookings found.</p>
        <?php endif; ?>

        <div class="text-center">
            <a href="user_dashboard.php" class="btn btn-primary btn-small">Back to Dashboard</a>
            <button class="btn btn-secondary btn-small" data-toggle="collapse" data-target="#notifications">View Notifications</button>
        </div>

        <div id="notifications" class="collapse mt-4">
            <h4>Notifications:</h4>
            <?php if ($notifications->num_rows > 0): ?>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($notification = $notifications->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($notification['message']); ?></td>
                                <td><?php echo htmlspecialchars($notification['created_at']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No notifications found.</p>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>