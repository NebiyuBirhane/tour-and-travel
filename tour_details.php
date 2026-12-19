<?php
session_start();
include('db.php'); // Include your database connection

// Check if the tour ID is provided
if (!isset($_GET['id'])) {
    echo "No tour selected!";
    exit();
}

$tour_id = intval($_GET['id']);

// Fetch tour details from the database
$stmt = $conn->prepare("SELECT tour_name, price, description, availability FROM tours WHERE tour_id = ?");
$stmt->bind_param("i", $tour_id);
$stmt->execute();
$result = $stmt->get_result();
$tour = $result->fetch_assoc();
$stmt->close();

if (!$tour) {
    echo "Tour not found!";
    exit();
}

// Get the image path from the URL
$image_path = isset($_GET['image']) ? htmlspecialchars($_GET['image']) : '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Details - <?php echo htmlspecialchars($tour['tour_name']); ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container my-5">
    <h2>Tour: <?php echo htmlspecialchars($tour['tour_name']); ?></h2>
    
    <!-- Display the tour image -->
    <?php if ($image_path): ?>
        <img src="images/<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($tour['tour_name']); ?>" class="img-fluid">
    <?php else: ?>
        <p>No image available.</p>
    <?php endif; ?>

    <p><strong>Price:</strong> <?php echo htmlspecialchars($tour['price']); ?></p>
    <p><strong>Description:</strong> <?php echo htmlspecialchars($tour['description']); ?></p>

    <a href="booking.php?id=<?php echo $tour_id; ?>" class="btn btn-primary">Book This Tour</a>
</div>
</body>
</html>