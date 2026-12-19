<?php
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: Alogin.php");
    exit();
}

// Include database connection
include '../db.php';

// Handle add tour form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tour_name = $_POST['tour_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $availability = $_POST['availability'];

    // Handle file upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $target_dir = "images/"; // Ensure this directory exists
        $image_file = $target_dir . basename($_FILES["image"]["name"]);
        
        // Move the uploaded file to the target directory
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $image_file)) {
            // Prepare the SQL statement with the image path
            $stmt = $conn->prepare("INSERT INTO tours (tour_name, description, price, availability, image_path) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdsd", $tour_name, $description, $price, $availability, $image_file);
            $stmt->execute();
            $stmt->close();
            
            // Alert message and redirect to manage_tours.php
            echo "<script>alert('Tour added successfully!'); window.location.href='manage_tours.php';</script>";
            exit();
        } else {
            echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
        }
    } else {
        echo "<script>alert('Please upload a valid image file.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Tour - Hawelti Tour & Car Rent</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h2 class="text-center">Add New Tour</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group col-md-4">
                <input type="text" name="tour_name" placeholder="Tour Name" required class="form-control">
            </div>
            <div class="form-group col-md-4">
                <input type="text" name="description" placeholder="Description" required class="form-control">
            </div>
            <div class="form-group col-md-4">
                <input type="number" name="price" placeholder="Price" required class="form-control">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-3">
                <select name="availability" required class="form-control">
                    <option value="1">Available</option>
                    <option value="0">Not Available</option>
                </select>
            </div>
            <div class="form-group col-md-4">
                <input type="file" name="image" accept="images/*" required class="form-control">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Add Tour</button>
        <a href="manage_tours.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>