<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: Alogin.php");
    exit();
}

require_once '../db.php';

if (isset($_POST['send_notification'])) {
    $user_id = $_POST['user_id'];
    $message = $_POST['message'];

    // Insert the notification into the database
    $stmt = $conn->prepare("INSERT INTO notifications (user_id, message, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("is", $user_id, $message);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Notification sent successfully'); window.location.href='view_car_bookings.php';</script>";
}

$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Notification - Admin Dashboard</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">Send Notification</h2>
    <form method="post" action="">
        <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_id); ?>">
        <div class="form-group">
            <label for="message">Message:</label>
            <textarea class="form-control" name="message" id="message" rows="4" required></textarea>
        </div>
        <button type="submit" name="send_notification" class="btn btn-primary">Send Notification</button>
        <a href="view_car_bookings.php" class="btn btn-secondary">Back to Bookings</a>
    </form>
</div>
</body>
</html>