<?php
session_start();
include('db.php'); // Include your database connection

// Fetch all tours from the database
$tours = [];
$stmt = $conn->prepare("SELECT * FROM tours");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $tours[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tours - Hawelti Tour & Car Rent</title>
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
    <h2 class="text-center mb-4"><br>Explore Our Tours</h2>
    <div class="row">
        <?php foreach ($tours as $tour): ?>
            <div class="col-md-4">
                <div class="card-premium tour-card h-100">
                    <?php 
                        $imagePath = '';
                        switch ($tour['tour_id']) {
                            case 1:
                                $imagePath = 'tour1.jpg';
                                break;
                            case 2:
                                $imagePath = 'axumBanner.jpg';
                                break;
                            case 3:
                                $imagePath = 'abuneYemaeta.jpg';
                                break;
                            case 4:
                                $imagePath = 'the-palace-of-yohannes.jpg';
                                break;
                            case 5:
                                $imagePath = 'Al-Nejashi-1.jpg';
                                break;
                            case 6:
                                $imagePath = 'martyrsMonument.jpg';
                                break;
                            case 7:
                                    $imagePath = 'wukroLodge.jpg';
                                    break;
                            case 8:
                                    $imagePath = 'wukroLodge.jpg';
                                    break;  
                            case 9:
                                    $imagePath = 'wukroLodge.jpg';
                                    break;
                            case 10:
                                    $imagePath = 'queenSaba.jpg';
                                    break;
                            case 11:
                                    $imagePath = 'debredamo.jpg';
                                    break;
                            case 12:
                                    $imagePath = 'wukroLodge.jpg';
                                    break;               
                            default:
                                $imagePath = 'defaultTour.jpg';
                        }
                    ?>
                    <div class="card-img-wrapper tour-card-img">
                        <img src="images/<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($tour['tour_name']); ?>">
                    </div>
                    <div class="card-body-premium">
                        <h5><?php echo htmlspecialchars($tour['tour_name']); ?></h5>
                        <p><?php echo isset($tour['description']) ? htmlspecialchars($tour['description']) : 'No description available.'; ?></p>
                        <a href="tour_details.php?id=<?php echo $tour['tour_id']; ?>&image=<?php echo urlencode($imagePath); ?>" class="btn btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include('include/footer.php'); ?>
</body>
</html>