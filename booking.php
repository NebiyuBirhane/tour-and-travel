<?php
session_start();
include('db.php'); // Include your database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$tour_id = isset($_GET['id']) ? intval($_GET['id']) : null;
$image_path = isset($_GET['image']) ? htmlspecialchars($_GET['image']) : '';

if (!$tour_id) {
    echo "Tour ID is missing!";
    exit();
}

// Fetch tour details from the database for display
$stmt = $conn->prepare("SELECT tour_name, price FROM tours WHERE tour_id = ?");
$stmt->bind_param("i", $tour_id);
$stmt->execute();
$result = $stmt->get_result();
$tour = $result->fetch_assoc();
$stmt->close();

if (!$tour) {
    echo "Tour not found!";
    exit();
}

// Initialize a variable for feedback
$booking_success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $number_of_visitors = $_POST['number_of_visitors'];
    $payment_method = $_POST['payment_method'];

    // Validate the date inputs
    if ($start_date >= $end_date) {
        echo "<script>alert('Start date must be before the end date.');</script>";
    } else {
        // Prepare and execute the booking insertion
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, tour_id, start_date, end_date, number_of_visitors, payment_method) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissis", $user_id, $tour_id, $start_date, $end_date, $number_of_visitors, $payment_method);

        if ($stmt->execute()) {
            $booking_success = true; // Set success flag if booking is successful
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Tour - <?php echo htmlspecialchars($tour['tour_name']); ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .btn-custom {
            font-size: 0.9rem;
            padding: 0.4rem 0.8rem;
        }
        .form-control-custom {
            height: calc(2.25rem + 2px);
            padding: 0.25rem 0.5rem;
            font-size: 0.9rem;
            max-width: 400px;
            margin: auto;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            <?php if ($booking_success): ?>
                alert('Tour booked successfully!');
            <?php endif; ?>

            var today = new Date().toISOString().split('T')[0];
            $('#startDate').attr('min', today);
            $('#endDate').attr('min', today);
        });

        function validateDates() {
            var startDate = new Date(document.getElementById('startDate').value);
            var endDate = new Date(document.getElementById('endDate').value);
            if (startDate >= endDate) {
                alert('Start date must be before the end date.');
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
<div class="container my-5">
    <h2 class="text-center">Book Tour: <?php echo htmlspecialchars($tour['tour_name']); ?></h2>
    <p class="text-center"><strong>Price per Person:</strong> ETB<?php echo htmlspecialchars($tour['price']); ?></p>

    <form action="" method="POST" onsubmit="return validateDates();" class="text-center">
        <input type="hidden" name="tour_id" value="<?php echo htmlspecialchars($tour_id); ?>">
        <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_id); ?>">

        <div class="form-group">
            <label for="startDate">Start Date:</label>
            <input type="date" name="start_date" id="startDate" class="form-control form-control-custom" required>
        </div>
        <div class="form-group">
            <label for="endDate">End Date:</label>
            <input type="date" name="end_date" id="endDate" class="form-control form-control-custom" required>
        </div>
        <div class="form-group">
            <label for="numberOfVisitors">Number of Visitors:</label>
            <input type="number" name="number_of_visitors" id="numberOfVisitors" class="form-control form-control-custom" min="1" required>
        </div>
        <div class="form-group">
            <label for="paymentMethod">Payment Method:</label>
            <select name="payment_method" id="paymentMethod" class="form-control form-control-custom" required>
                <option value="" disabled selected>Select Method</option>
                <option value="chapa">Chapa</option>
                <option value="Cash">Cash on Arrival</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary btn-custom mt-4">Confirm Booking</button>
    </form>
</div>
</body>
</html>