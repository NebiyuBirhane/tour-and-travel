<?php
include '../db.php'; // Ensure db.php exists and properly connects to the database

session_start();

$error = ''; // Initialize error variable

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Fetch admin details from the database
    $stmt = $conn->prepare("SELECT * FROM admin_users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Admin found, set session and redirect to admin dashboard
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php"); // Redirect to admin dashboard
        exit(); // Make sure to exit after header redirect
    } else {
        // Invalid login, set an error message
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/admin_style.css"> <!-- Add your custom admin styles here -->
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Admin Login</h2>

        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card p-4 shadow">
                    <form action="Alogin.php" method="POST">
                        <div class="form-group">
                            <label for="username">Username:</label>
                            <input type="text" class="form-control" id="username" name="username" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label for="password">Password:</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block" name="login">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <script>
            alert("<?php echo $error; ?>"); // Display alert with the error message
        </script>
    <?php endif; ?>
</body>
</html>