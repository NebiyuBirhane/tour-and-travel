<?php
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: Alogin.php");
    exit();
}

// Include database connection
include '../db.php';

// Handle delete action
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_car'])) {
    $car_id = $_POST['car_id'];
    
    // Delete related records in car_bookings
    $stmt = $conn->prepare("DELETE FROM car_bookings WHERE car_id = ?");
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $stmt->close();
    
    // Now delete the car itself
    $stmt = $conn->prepare("DELETE FROM cars WHERE car_id = ?");
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $stmt->close();

    // Alert message and redirect to manage_cars.php
    echo "<script>alert('Car deleted successfully!'); window.location.href='manage_cars.php';</script>";
    exit();
}

// Fetch all cars
$cars = $conn->query("SELECT * FROM cars");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Cars - Hawelti Tour & Car Rent</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h2 class="text-center">Manage Cars</h2>

    <h4>Car List</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Car ID</th>
                <th>Car Name</th>
                <th>Model</th>
                <th>Price Per Day</th>
                <th>Availability</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($car = $cars->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $car['car_id']; ?></td>
                    <td><?php echo $car['car_name']; ?></td>
                    <td><?php echo $car['model']; ?></td>
                    <td><?php echo $car['price_per_day']; ?></td>
                    <td><?php echo $car['availability'] ? 'Available' : 'Not Available'; ?></td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="car_id" value="<?php echo $car['car_id']; ?>">
                            <button type="submit" name="delete_car" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                        <a href="add_car.php" class="btn btn-primary btn-sm">Add</a> <!-- Add button inside actions -->
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div>

</body>
</html>

<?php
$conn->close();
?>