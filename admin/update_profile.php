<?php
include '../db.php'; // Ensure db.php exists and properly connects to the database
session_start();

// Fetch the admin details from the database
$stmt = $conn->prepare("SELECT * FROM admin_users WHERE username = ?");
$stmt->bind_param("s", $_SESSION['admin']);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $username = $_POST['username'];
    $email = $_POST['email'];

    // Check if the current password matches the database password
    if ($current_password !== $admin['password']) {
        $error = "Current password is incorrect.";
    } else {
        // Update the profile details in the database
        $stmt = $conn->prepare("UPDATE admin_users SET username = ?, password = ?, email = ? WHERE id = ?");
        $stmt->bind_param("sssi", $username, $new_password, $email, $admin['id']);
        
        if ($stmt->execute()) {
            // Update session variable if username changed
            if ($username !== $_SESSION['admin']) {
                $_SESSION['admin'] = $username;
            }
            // Redirect with alert
            echo "<script>alert('Profile updated successfully!'); window.location.href='admin_dashboard.php';</script>";
            exit();
        } else {
            $error = "Failed to update profile.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/admin_style.css"> <!-- Add your custom admin styles here -->
    <style>
        body {
            background-color: #f8f9fa; /* Light background color */
        }
        .card {
            border-radius: 10px; /* Rounded corners for the card */
            max-width: 400px; /* Limit the card width */
            margin: auto; /* Center the card */
        }
        .form-control {
            border-radius: 5px; /* Rounded corners for the input fields */
        }
        .btn-primary {
            background-color: #007bff; /* Customize button color */
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056b3; /* Darker shade on hover */
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Update Profile</h2>
        <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
        
        <div class="card p-4 shadow">
            <form action="update_profile.php" method="POST">
                <div class="form-group">
                    <label for="username">First Name:</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?php echo $admin['username']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo $admin['email']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="current_password">Current Password:</label>
                    <input type="password" class="form-control" id="current_password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label for="new_password">New Password:</label>
                    <input type="password" class="form-control" id="new_password" name="new_password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Update Profile</button>
            </form>
        </div>
    </div>
</body>
</html>