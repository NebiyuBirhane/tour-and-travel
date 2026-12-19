<?php
session_start();
include('db.php'); // Include your database connection

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userId = $_SESSION['user_id'] ?? null;

// Redirect to login page if not logged in
if (!$isLoggedIn) {
    header("Location: login.php");
    exit();
}

// Get car_id and image_path from URL and check if they exist
$carId = isset($_GET['car_id']) ? $_GET['car_id'] : null;
$imagePath = isset($_GET['image_path']) ? $_GET['image_path'] : null;

if (!$carId || !$imagePath) {
    echo "Car ID or Image Path is missing!";
    exit();
}

// Fetch car details based on car_id
$stmt = $conn->prepare("SELECT car_name, price_per_day FROM cars WHERE car_id = ?");
$stmt->bind_param("i", $carId);
$stmt->execute();
$result = $stmt->get_result();
$car = $result->fetch_assoc();
$stmt->close();

if (!$car) {
    echo "Car not found!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Form - <?php echo htmlspecialchars($car['car_name']); ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            max-width: 500px;
            margin: auto;
        }
        .car-image {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        .form-control, .btn {
            border-radius: 5px;
        }
    </style>
    <script>
        function validateDates() {
            const startDate = document.querySelector('input[name="start_date"]');
            const endDate = document.querySelector('input[name="end_date"]');
            if (new Date(startDate.value) > new Date(endDate.value)) {
                alert("End date must be after the start date.");
                return false;
            }
            return true;
        }

        // Set min attribute to today's date for date inputs
        window.onload = function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById("startDate").setAttribute("min", today);
            document.getElementById("endDate").setAttribute("min", today);
        };
    </script>
</head>
<body>
    <div class="container my-5">
        <h2 class="text-center mb-4">Rent <?php echo htmlspecialchars($car['car_name']); ?></h2>
        
        <div class="text-center mb-3">
            <img src="images/car image/<?php echo htmlspecialchars($imagePath); ?>" class="car-image img-fluid" alt="<?php echo htmlspecialchars($car['car_name']); ?>">
        </div>
        
        <form action="process_rental.php" method="POST" onsubmit="return validateDates();">
            <input type="hidden" name="car_id" value="<?php echo htmlspecialchars($carId); ?>">
            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($userId); ?>">

            <div class="form-group">
                <label>Car Name:</label>
                <p><?php echo htmlspecialchars($car['car_name']); ?></p>
            </div>
            <div class="form-group">
                <label>Price per Day:</label>
                <p>$<?php echo htmlspecialchars($car['price_per_day']); ?></p>
            </div>

            <div class="form-group">
                <label for="pickupLocation">Pickup Location:</label>
                <input type="text" name="pickup_location" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="dropoffLocation">Dropoff Location:</label>
                <input type="text" name="dropoff_location" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="startDate">Start Date:</label>
                <input type="date" name="start_date" id="startDate" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="endDate">End Date:</label>
                <input type="date" name="end_date" id="endDate" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="paymentMethod">Payment Method:</label>
                <select name="payment_method" class="form-control" required>
                    <option value="" disabled selected>Select Method</option>
                    <option value="Mpessa">chapa</option>
                    <option value="cash">Cash on Pickup</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary btn-block mt-4">Confirm Rental</button>
        </form>
    </div>
</body>
</html>