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
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_tour'])) {
    $tour_id = $_POST['tour_id'];
    
    // Delete related records in bookings if applicable
    $stmt = $conn->prepare("DELETE FROM bookings WHERE tour_id = ?");
    $stmt->bind_param("i", $tour_id);
    $stmt->execute();
    $stmt->close();
    
    // Now delete the tour itself
    $stmt = $conn->prepare("DELETE FROM tours WHERE tour_id = ?");
    $stmt->bind_param("i", $tour_id);
    $stmt->execute();
    $stmt->close();

    // Alert message and redirect to manage_tours.php
    echo "<script>alert('Tour deleted successfully!'); window.location.href='manage_tours.php';</script>";
    exit();
}

// Fetch all tours
$tours = $conn->query("SELECT * FROM tours");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tours - Hawelti Tour & Car Rent</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h2 class="text-center">Manage Tours</h2>

    <h4>Tour List</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tour ID</th>
                <th>Tour Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Availability</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($tour = $tours->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $tour['tour_id']; ?></td>
                    <td><?php echo $tour['tour_name']; ?></td>
                    <td><?php echo $tour['description']; ?></td>
                    <td><?php echo $tour['price']; ?></td>
                    <td><?php echo $tour['availability'] ? 'Available' : 'Not Available'; ?></td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="tour_id" value="<?php echo $tour['tour_id']; ?>">
                            <button type="submit" name="delete_tour" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                        <a href="add_tour.php" class="btn btn-primary btn-sm">Add</a> <!-- Add button inside actions -->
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