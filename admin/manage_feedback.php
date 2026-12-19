<?php
session_start();
include '../db.php'; // Include database connection

// Delete feedback if 'delete_id' is set
if (isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    
    // Prepare and execute the delete query
    $stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();

    // Check if the delete was successful
    if ($stmt->affected_rows > 0) {
        echo "<script>alert('Feedback deleted successfully.');</script>";
    } else {
        echo "<script>alert('Error deleting feedback.');</script>";
    }

    $stmt->close();
}

// Fetch all feedback messages
$result = $conn->query("SELECT * FROM messages ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Feedback - Admin Dashboard</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/admin.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>
<body>
    <!-- Admin Navigation -->
    <?php include('admin_navbar.php'); ?>

    <div class="container mt-5">
        <h2 class="text-center mb-4">User Feedback</h2>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['subject']); ?></td>
                            <td><?php echo htmlspecialchars(substr($row['message'], 0, 50)); ?>...</td>
                            <td>
                                <!-- Read button to open modal -->
                                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#readModal<?php echo $row['id']; ?>">
                                    Read
                                </button>

                                <!-- Delete button inside a form to send POST request -->
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this feedback?');">Delete</button>
                                </form>

                                <!-- Modal for Read button -->
                                <div class="modal fade" id="readModal<?php echo $row['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="readModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="readModalLabel<?php echo $row['id']; ?>">Feedback from <?php echo htmlspecialchars($row['name']); ?></h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                                                <p><strong>Subject:</strong> <?php echo htmlspecialchars($row['subject']); ?></p>
                                                <p><strong>Message:</strong></p>
                                                <p><?php echo nl2br(htmlspecialchars($row['message'])); ?></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>