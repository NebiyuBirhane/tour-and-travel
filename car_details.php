<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=car-details.php?id=' . $_GET['id']);
    exit;
}

// Fetch car details from the database
$car_id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM cars WHERE car_id = ?");
$stmt->bind_param('i', $car_id);
$stmt->execute();
$car = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($car['car_name']); ?> - Rent a Car</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <!-- Navigation -->
    <?php include('navbar.php'); ?>

    <div class="container my-5">
        <h2 class="text-center"><?php echo htmlspecialchars($car['car_name']); ?></h2>
        <div class="row">
            <div class="col-md-6">
                <img src="<?php echo htmlspecialchars($car['car_image']); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($car['car_name']); ?>">
            </div>
            <div class="col-md-6">
                <h3>Description:</h3>
                <p><?php echo htmlspecialchars($car['description']); ?></p>
                <p><strong>Price per day:</strong> $<?php echo htmlspecialchars($car['price_per_day']); ?></p>
                <a href="book_car.php?id=<?php echo $car_id; ?>" class="btn btn-primary">Proceed to Booking</a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include('include/footer.php'); ?>
</body>
</html>