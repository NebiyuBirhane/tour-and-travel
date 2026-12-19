<?php
include 'db.php'; // Include  database connection file

$success = false; // Flag to track registration success
$error = ''; // Initialize the error variable
$redirect = false; // Flag to handle redirection

if (isset($_POST['register'])) {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Check if password and confirm password match
    if ($password !== $confirmPassword) {
        $error = "Passwords do not match!";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Check if email already exists
        $checkEmail = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $checkEmail->bind_param("s", $email); // Bind email parameter
        $checkEmail->execute();
        $result = $checkEmail->get_result();

        if ($result->num_rows > 0) {
            // Email already exists
            $error = "Email already registered!";
            $redirect = true; // Set redirect flag to true
        } else {
            // Insert user into the database
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
            $stmt->bind_param("sss", $name, $email, $hashedPassword); // Bind parameters
            if ($stmt->execute()) {
                // Set the success flag to true
                $success = true;
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Hawelti Tours</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .card {
            padding: 1rem; /* Decrease padding for the card */
            margin: auto; /* Center the card */
        }

        .form-group {
            margin-bottom: 0.5rem; /* Decrease bottom margin for form groups */
        }

        h2 {
            margin-bottom: 1rem; /* Decrease margin for the heading */
        }

        .btn {
            margin-top: 1rem; /* Add some space above the button */
        }
    </style>
    <script>
        // Function to show an alert and redirect
        function showAlert(message, redirectUrl) {
            alert(message); // Display the alert message
            if (redirectUrl) {
                window.location.href = redirectUrl; // Redirect after alert
            }
        }
    </script>
</head>
<body>
    
    <!-- Navigation -->
    <?php include('navbar_guest.php'); ?>

    <!-- Registration Form Section -->
    <div class="container mt-5">
        <h2 class="text-center"><br>Register</h2>
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card">
                    <!-- Registration Form -->
                    <form method="POST" action="register.php">
                        <div class="form-group">
                            <label for="name">Full Name:</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password:</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                        </div>
                        <div class="form-group">
                            <label for="confirm-password">Confirm Password:</label>
                            <input type="password" class="form-control" id="confirm-password" name="confirm_password" placeholder="Confirm your password" required>
                        </div>
                        <button type="submit" name="register" class="btn btn-primary btn-block">Register</button>
                    </form>
                    <p class="text-center mt-3">Already have an account? <a href="login.php">Login here</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Check for success or error messages and handle them
        <?php if ($success): ?>
            showAlert('Account successfully created!', 'login.php'); // Show success alert and redirect to login
        <?php elseif (!empty($error)): ?>
            showAlert('<?php echo $error; ?>', '<?php echo $redirect ? 'login.php' : ''; ?>'); // Show error alert and redirect if applicable
        <?php endif; ?>
    </script>

    <!-- Footer -->
    <?php include('include/footer.php'); ?>

</body>
</html>