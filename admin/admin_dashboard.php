<?php
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: Alogin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Hawelti Tour & Car Rent</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/admin_style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"> <!-- Font Awesome -->
</head>
<body>

    <!-- Sidebar Navigation -->
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="bg-dark text-white border-right" id="sidebar-wrapper">
            <div class="sidebar-heading text-center py-4"><strong>Admin Dashboard</strong></div>
            <div class="list-group list-group-flush">
                <a href="admin_dashboard.php" class="list-group-item list-group-item-action bg-dark text-light">Dashboard Home</a>
                <a href="manage_tours.php" class="list-group-item list-group-item-action bg-dark text-light">Manage Tours</a>
                <a href="manage_cars.php" class="list-group-item list-group-item-action bg-dark text-light">Manage Cars</a>
                <a href="manage_bookings.php" class="list-group-item list-group-item-action bg-dark text-light">Manage Bookings</a>
                <a href="manage_users.php" class="list-group-item list-group-item-action bg-dark text-light">Manage Users</a>
                <a href="manage_feedback.php" class="list-group-item list-group-item-action bg-dark text-light">Manage Feedback</a>
                <a href="update_profile.php" class="list-group-item list-group-item-action bg-dark text-light">Update Profile</a>
                <a href="logout.php" class="list-group-item list-group-item-action bg-danger text-light">Logout</a>
            </div>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item">
                            <span class="nav-link">Welcome,  <?php echo $_SESSION['admin']; ?>!</span>
                        </li>
                    </ul>
                </div>
            </nav>

            <div class="container-fluid mt-4">
                <h2 class="text-center mb-4">Admin Dashboard</h2>
                <p class="text-center mb-5">Manage the key aspects of Hawelti Tour & Car Rent efficiently.</p>

                <div class="row">
                    <!-- Manage Tours -->
                    <div class="col-md-4">
                        <div class="card text-white mb-4 bg-primary">
                            <div class="card-header">Manage Tours</div>
                            <div class="card-body">
                                <h5 class="card-title">Tours Overview</h5>
                                <p class="card-text">View, add, update, or delete tour packages.</p>
                                <a href="manage_tours.php" class="btn btn-light">Go to Tours</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Manage Cars -->
                    <div class="col-md-4">
                        <div class="card text-white mb-4 bg-primary">
                            <div class="card-header">Manage Cars</div>
                            <div class="card-body">
                                <h5 class="card-title">Car Rental Management</h5>
                                <p class="card-text">Handle car rentals including adding, updating, and removing cars.</p>
                                <a href="manage_cars.php" class="btn btn-light">Go to Cars</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Manage Bookings -->
                    <div class="col-md-4">
                        <div class="card text-white mb-4 bg-primary">
                            <div class="card-header">Manage Bookings</div>
                            <div class="card-body">
                                <h5 class="card-title">Booking Overview</h5>
                                <p class="card-text">View and manage all car and tour bookings.</p>
                                <a href="manage_bookings.php" class="btn btn-light">Go to Bookings</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Manage Users -->
                    <div class="col-md-4">
                        <div class="card text-white mb-4 bg-primary">
                            <div class="card-header">Manage Users</div>
                            <div class="card-body">
                                <h5 class="card-title">User Management</h5>
                                <p class="card-text">View, send notification, or delete registered users.</p>
                                <a href="manage_users.php" class="btn btn-light">Go to Users</a>
                            </div>
                        </div>
                    </div>

                    <!-- Manage Feedback -->
                    <div class="col-md-4">
                        <div class="card text-white mb-4 bg-primary">
                            <div class="card-header">Manage Feedback</div>
                            <div class="card-body">
                                <h5 class="card-title">Customer Feedback</h5>
                                <p class="card-text">View and respond to feedback from users.</p>
                                <a href="manage_feedback.php" class="btn btn-light">Go to Feedback</a>
                            </div>
                        </div>
                    </div>

                    <!-- Update Profile -->
                    <div class="col-md-4">
                        <div class="card text-white mb-4 bg-primary">
                            <div class="card-header">Update Profile</div>
                            <div class="card-body">
                                <h5 class="card-title">Admin Profile</h5>
                                <p class="card-text">Update your admin profile and account details.</p>
                                <a href="update_profile.php" class="btn btn-light">Update Profile</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /#page-content-wrapper -->
    </div>
    <!-- /#wrapper -->

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <?php include('admin_footer.php'); ?>
</body>
</html>