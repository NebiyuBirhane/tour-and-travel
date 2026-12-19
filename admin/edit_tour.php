<?php
include '../db.php'; // Include database connection

// Fetch the tour details
if (isset($_GET['id'])) {
    $tour_id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM tours WHERE id = ?");
    $stmt->bind_param('i', $tour_id);
    $stmt->execute();
    $tour = $stmt->get_result()->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $description = htmlspecialchars($_POST['description']);
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $image = $_POST['image']; // Assuming you have the image URL or path

    $stmt = $conn->prepare("UPDATE tours SET name = ?, description = ?, price = ?, duration = ?, image = ? WHERE id = ?");
    $stmt->bind_param('ssdssi', $name, $description, $price, $duration, $image, $tour_id);
    
    if ($stmt->execute()) {
        header('Location: manage_tours.php');
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tour - Admin Dashboard</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

    <!-- Navigation -->
    <?php include('admin_navbar.php'); ?>

    <div class="container mt-5">
        <h2 class="text-center">Edit Tour</h2>
        <form action="edit_tour.php?id=<?php echo $tour_id; ?>" method="POST">
            <div class="form-group">
                <label for="name">Tour Name:</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($tour['name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($tour['description']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="price">Price:</label>
                <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($tour['price']); ?>" required>
            </div>
            <div class="form-group">
                <label for="duration">Duration (in hours):</label>
                <input type="number" class="form-control" id="duration" name="duration" value="<?php echo htmlspecialchars($tour['duration']); ?>" required>
            </div>
            <div class="form-group">
                <label for="image">Image URL:</label>
                <input type="text" class="form-control" id="image" name="image" value="<?php echo htmlspecialchars($tour['image']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Tour</button>
        </form>
    </div>
</body>
</html>