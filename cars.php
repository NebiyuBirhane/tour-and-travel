<?php
session_start();
include('db.php'); // Include your database connection

// Fetch all cars from the database
$cars = [];
$stmt = $conn->prepare("SELECT * FROM cars");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $cars[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cars - Hawelti Tour & Car Rent</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/premium.css">
    <style>
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body>
<?php 
    if (isset($_SESSION['user_id'])) {
        include('navbar.php');
    } else {
        include('navbar_guest.php');
    }
?>

<div class="container my-5">
    <h2 class="text-center mb-4"><br>Explore Our Cars</h2>
    <div class="row">
        <?php foreach ($cars as $car): ?>
            <div class="col-md-4">
                <div class="card-premium tour-card h-100">
                    <?php 
                        $imagePath = '';
                        switch ($car['car_id']) {
                            case 6:
                                $imagePath = 'images/car_image/hammer.jpg';
                                break;
                            case 7:
                                $imagePath = 'images/car_image/tesla.jpg';
                                break;
                            case 8:
                                $imagePath = 'images/car_image/corola.jpg';
                                break;
                            case 9:
                                $imagePath = 'images/car_image/toyota.jpg';
                                break;
                            case 10:
                                $imagePath = 'images/car_image/Nissan.jpg';
                                break;
                            case 11:
                                $imagePath = 'images/car_image/hyundai.jpg';
                                break;
                            default:
                                $imagePath = 'images/car_image/.jpg';
                        }
                    ?>
                    <div class="card-img-wrapper tour-card-img">
                        <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($car['car_name']); ?>">
                    </div>
                    <div class="card-body-premium">
                        <h5><?php echo htmlspecialchars($car['car_name']); ?></h5>
                        <p><?php echo isset($car['description']) ? htmlspecialchars($car['description']) : 'No description available.'; ?></p>
                        <p class="car-card-price"><?php echo htmlspecialchars($car['price_per_day']); ?> Birr/day</p>
                        <a href="rent_form.php?car_id=<?php echo $car['car_id']; ?>&image_path=<?php echo urlencode($imagePath); ?>" class="btn btn-outline-primary">Rent This Car</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include('include/footer.php'); ?>
</body>
</html>