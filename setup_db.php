<?php
// Database setup script for Hawelti Tour & Car Rent
// Run this in your browser: http://localhost/Tour/setup_db.php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hawelti_db";

// Step 1: Create the database
$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) {
    die("<h3 style='color:red'>Connection failed: " . $conn->connect_error . "</h3>");
}

$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "<h3 style='color:green'>✓ Database '$dbname' created (or already exists).</h3>";
} else {
    echo "<h3 style='color:red'>✗ Error creating database: " . $conn->error . "</h3>";
    $conn->close();
    exit;
}
$conn->close();

// Step 2: Connect to the new database and create tables
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("<h3 style='color:red'>Connection to $dbname failed: " . $conn->connect_error . "</h3>");
}

$tables = [
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(20) DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB",
    "CREATE TABLE IF NOT EXISTS tours (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tour_name VARCHAR(150) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        availability VARCHAR(50) DEFAULT 'Available',
        image_path VARCHAR(255) DEFAULT 'defaultTour.jpg',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB",
    "CREATE TABLE IF NOT EXISTS cars (
        id INT AUTO_INCREMENT PRIMARY KEY,
        car_name VARCHAR(150) NOT NULL,
        model VARCHAR(100),
        price_per_day DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        availability VARCHAR(50) DEFAULT 'Available',
        image VARCHAR(255) DEFAULT 'default_car.jpg',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB",
    "CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        tour_id INT NOT NULL,
        car_id INT NULL,
        start_date DATE NOT NULL,
        end_date DATE NOT NULL,
        number_of_visitors INT DEFAULT 1,
        total_price DECIMAL(10,2) DEFAULT 0.00,
        payment_method VARCHAR(50),
        status VARCHAR(20) DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE,
        FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE SET NULL
    ) ENGINE=InnoDB",
    "CREATE TABLE IF NOT EXISTS car_bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        car_id INT NOT NULL,
        pickup_location VARCHAR(255),
        dropoff_location VARCHAR(255),
        start_date DATE NOT NULL,
        end_date DATE NOT NULL,
        total_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        tx_ref VARCHAR(100) UNIQUE,
        status VARCHAR(20) DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
    ) ENGINE=InnoDB",
    "CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL,
        subject VARCHAR(200),
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB",
    "CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB
];

foreach ($tables as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green'>✓ Table created successfully.</p>";
    } else {
        echo "<p style='color:red'>✗ Error creating table: " . $conn->error . "</p>";
    }
}

// Step 3: Insert sample data
$sampleData = [
    "INSERT IGNORE INTO users (name, email, password, role) VALUES 
        ('Admin User', 'admin@haweltitour.com', '\\$2y\\$10\\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
        ('Demo User', 'user@haweltitour.com', '\\$2y\\$10\\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user')",
    "INSERT IGNORE INTO tours (tour_name, description, price, availability, image_path) VALUES 
        ('Axum Historical Tour', 'Explore the ancient city of Axum with its famous obelisks and rich history.', 1200.00, 'Available', 'axumBanner.jpg'),
        ('Debredamo Monastery', 'Visit the ancient monastery on a flat-topped mountain.', 800.00, 'Available', 'debredamo.jpg'),
        ('Abune Yemata Church', 'Rock-hewn church perched on a sandstone pillar.', 1500.00, 'Available', 'abuneYemaeta.jpg'),
        ('Queen of Saba Tour', 'Historic site linked to the legendary Queen of Saba.', 900.00, 'Available', 'queenSaba.jpg'),
        ('Al-Nejashi Tour', 'Historic mosque and early Islamic heritage site.', 700.00, 'Available', 'Al-Nejashi-1.jpg')",
    "INSERT IGNORE INTO cars (car_name, model, price_per_day, availability, image) VALUES 
        ('Toyota Land Cruiser', '2020', 2500.00, 'Available', 'Landcruiser.jpg'),
        ('Nissan Patrol', '2019', 2000.00, 'Available', 'Nissan.jpg'),
        ('Tesla Model 3', '2021', 3500.00, 'Available', 'tesla.jpg'),
        ('Toyota Corolla', '2018', 1500.00, 'Available', 'toyota.jpg')"
];

foreach ($sampleData as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green'>✓ Sample data inserted.</p>";
    } else {
        echo "<p style='color:red'>✗ Error inserting sample data: " . $conn->error . "</p>";
    }
}

$conn->close();

echo "<h3 style='color:green'>✓ Database setup complete!</h3>";
echo "<p><a href='index.php' style='padding:10px 20px; background:#8b4513; color:#fff; text-decoration:none; border-radius:5px;'>Go to Homepage</a></p>";
echo "<p><em>Note: Delete setup_db.php after running it for security.</em></p>";
?>
<style>
  body { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; padding: 0 20px; line-height: 1.6; }
</style>