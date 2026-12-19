<?php
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: Alogin.php");
    exit();
}

// Include database connection
include '../db.php';

// Handle add car form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $car_name = $_POST['car_name'];
    $model = $_POST['model'];
    $price_per_day = $_POST['price_per_day'];
    $availability = $_POST['availability'];

    // Handle image upload
    $image = $_FILES['image'];
    $imagePath = '';

    // Check if an image was uploaded
    if ($image['error'] == UPLOAD_ERR_OK) {
        // Set the target directory and file name
        $targetDir = "images/car_image/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true); // Create the directory if it doesn't exist
        }
        $imageName = basename($image['name']); // Get the image name
        $imagePath = $imageName; // Store only the image name

        // Move the uploaded file to the target directory
        if (move_uploaded_file($image['tmp_name'], $targetDir . $imageName)) {
            // Successfully uploaded image
        } else {
            echo "<script>alert('Image upload failed!');</script>";
        }
    } else {
        echo "<script>alert('No image uploaded!');</script>";
    }

    // Insert car details into the database
    $stmt = $conn->prepare("INSERT INTO cars (car_name, model, price_per_day, availability, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdis", $car_name, $model, $price_per_day, $availability, $imagePath); // Ensure correct binding
    $stmt->execute();
    $stmt->close();

    // Alert message and redirect to manage_cars.php
    echo "<script>alert('Car added successfully!'); window.location.href='manage_cars.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Car - Hawelti Tour & Car Rent</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h2 class="text-center">Add New Car</h2>
    <form method="POST" enctype="multipart/form-data"> <!-- Add enctype for file upload -->
        <div class="form-row">
            <div class="form-group col-md-3">
                <input type="text" name="car_name" placeholder="Car Name" required class="form-control">
            </div>
            <div class="form-group col-md-3">
                <input type="text" name="model" placeholder="Model" required class="form-control">
            </div>
            <div class="form-group col-md-3">
                <input type="number" name="price_per_day" placeholder="Price Per Day" required class="form-control">
            </div>
            <div class="form-group col-md-3">
                <select name="availability" required class="form-control">
                    <option value="1">Available</option>
                    <option value="0">Not Available</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <input type="file" name="image" required class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Add Car</button>
        <a href="manage_cars.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>