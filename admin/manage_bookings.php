<?php
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: Alogin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<?php include('admin_navbar.php'); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Hawelti Tour & Car Rent</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/admin_style.css"> <!-- Add custom styles for the dashboard -->
</head>
<body>

    <div class="container mt-4">
        <h2 class="text-center">Manage Bookings</h2>
        <div class="text-center mb-4">
            <a href="view_car_bookings.php" class="btn btn-primary">View Car Bookings</a>
            <a href="view_tour_bookings.php" class="btn btn-success">View Tour Bookings</a>
        </div>
    </div>

    <?php include('admin_footer.php'); ?>
</body>
</html>