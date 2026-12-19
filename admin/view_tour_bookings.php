<?php
session_start();
// Check if the admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: Alogin.php");
    exit();
}

require_once '../db.php'; // Include database connection file

// Handle Confirm action
if (isset($_GET['confirm_id'])) {
    $confirm_id = $_GET['confirm_id'];
    $status_query = "SELECT status FROM bookings WHERE booking_id = ?";
    $stmt = $conn->prepare($status_query);
    $stmt->bind_param("i", $confirm_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();
    $stmt->close();

    if ($booking) {
        if ($booking['status'] === 'Confirmed') {
            echo "<script>alert('Booking already confirmed.'); window.location.href='view_tour_bookings.php';</script>";
            exit();
        } else {
            $update_query = "UPDATE bookings SET status = 'Confirmed' WHERE booking_id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("i", $confirm_id);
            $stmt->execute();
            $stmt->close();
            echo "<script>alert('Booking has been confirmed successfully.'); window.location.href='view_tour_bookings.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Booking not found.'); window.location.href='view_tour_bookings.php';</script>";
        exit();
    }
}

// Handle Cancel action
if (isset($_GET['cancel_id'])) {
    $cancel_id = $_GET['cancel_id'];
    $delete_query = "DELETE FROM bookings WHERE booking_id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $cancel_id);
    $stmt->execute();
    $stmt->close();
    echo "<script>alert('Booking has been canceled successfully.'); window.location.href='view_tour_bookings.php';</script>";
    exit();
}

$query = "SELECT * FROM bookings"; 
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Bookings - Hawelti Tour & Car Rent</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            padding-top: 60px; /* Offset for fixed navbar */
        }
        .table td, .table th {
            vertical-align: middle;
            text-align: center;
        }
        .table-responsive {
            overflow-x: auto;
        }
    </style>
</head>
<body>
<!-- Responsive Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <a class="navbar-brand" href="#">Hawelti Admin</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="manage_tours.php">Manage Tours</a></li>
            <li class="nav-item"><a class="nav-link" href="manage_cars.php">Manage Cars</a></li>
            <li class="nav-item"><a class="nav-link" href="view_tour_bookings.php">Tour Bookings</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="text-center">Tour Bookings</h2>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>Booking ID</th>
                    <th>User ID</th>
                    <th>Tour ID</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['booking_id']; ?></td>
                        <td><?php echo $row['user_id']; ?></td>
                        <td><?php echo $row['tour_id']; ?></td>
                        <td><?php echo $row['start_date']; ?></td>
                        <td><?php echo $row['end_date']; ?></td>
                        <td><?php echo $row['total_price']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td>
                            <a href="view_tour_bookings.php?confirm_id=<?php echo $row['booking_id']; ?>" class="btn btn-success btn-sm mb-1">Confirm</a>
                            <a href="view_tour_bookings.php?cancel_id=<?php echo $row['booking_id']; ?>" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Cancel this booking?');">Cancel</a>
                            <a href="send_notification.php?id=<?php echo $row['booking_id']; ?>&user_id=<?php echo $row['user_id']; ?>" class="btn btn-info btn-sm">Notify</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>