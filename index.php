<?php
session_start();
$conn = null;
try {
    include('db.php');
    if ($conn && $conn->connect_error) {
        $conn = null;
    }
} catch (Exception $e) {
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hawelti Tour & Car Rent</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Georgian:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/premium.css">
</head>

<body>

    <!-- Navigation Bar -->
    <?php include 'navbar_guest.php'; ?>
    <!-- Hero Section -->
<section class="hero-section">
    <div class="hero-bg" style="background-image: url('images/axumbaskets.jpg');"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <span class="kicker">Discover Tigray</span>
        <h1>Welcome to Hawelti Tour &amp; Car Rent</h1>
        <p>Explore the ancient wonders, historic monasteries, and breathtaking landscapes of Tigray with our premium tours and car rentals.</p>
        <div class="hero-actions">
            <a href="tours.php" class="btn btn-primary-premium btn-premium">Book a Tour</a>
            <a href="cars.php" class="btn btn-outline-premium btn-premium">Rent a Car</a>
        </div>
    </div>
</section>

<!-- Featured Destinations Section -->
<section class="py-5">
    <div class="container">
        <div class="section-header">
            <span class="kicker">Featured Destinations</span>
            <h2>Discover the Beauty of Tigray</h2>
            <p>From ancient obelisks to mountain monasteries, explore Tigray's most iconic destinations.</p>
        </div>
        <div class="row g-4 destination-row">
            <div class="col-md-4">
                <div class="card-premium destination-card h-100">
                    <div class="card-img-wrapper">
                        <img src="images/axumBanner.jpg" alt="Axum">
                    </div>
                    <div class="card-body-premium">
                        <h5>Axum</h5>
                        <p>Ancient city with obelisks and rich history.</p>
                        <a href="tours.php" class="explore-link">Explore <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-premium destination-card h-100">
                    <div class="card-img-wrapper">
                        <img src="images/queenSaba.jpg" alt="Queen of Saba">
                    </div>
                    <div class="card-body-premium">
                        <h5>Queen of Saba</h5>
                        <p>Historic site linked to the legendary Queen of Saba.</p>
                        <a href="tours.php" class="explore-link">Explore <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-premium destination-card h-100">
                    <div class="card-img-wrapper">
                        <img src="images/debredamo.jpg" alt="Debredamo">
                    </div>
                    <div class="card-body-premium">
                        <h5>Debredamo</h5>
                        <p>Ancient monastery on a flat-topped mountain.</p>
                        <a href="tours.php" class="explore-link">Explore <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-premium destination-card h-100">
                    <div class="card-img-wrapper">
                        <img src="images/wukroLodge.jpg" alt="Wukro Lodge">
                    </div>
                    <div class="card-body-premium">
                        <h5>Wukro Lodge</h5>
                        <p>Scenic retreat with stunning mountain views.</p>
                        <a href="tours.php" class="explore-link">Explore <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-premium destination-card h-100">
                    <div class="card-img-wrapper">
                        <img src="images/abuneYemaeta.jpg" alt="Abune Yemata">
                    </div>
                    <div class="card-body-premium">
                        <h5>Abune Yemata</h5>
                        <p>Rock-hewn church perched on a sandstone pillar.</p>
                        <a href="tours.php" class="explore-link">Explore <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-premium destination-card h-100">
                    <div class="card-img-wrapper">
                        <img src="images/Al-Nejashi-1.jpg" alt="Al-Nejashi">
                    </div>
                    <div class="card-body-premium">
                        <h5>Al-Nejashi</h5>
                        <p>Historic mosque and early Islamic heritage site.</p>
                        <a href="tours.php" class="explore-link">Explore <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Tours Section -->
<section class="py-5">
    <div class="container">
        <div class="section-header">
            <span class="kicker">Featured Tours</span>
            <h2>Our Top Tour Packages</h2>
            <p>Handpicked journeys through Tigray's most breathtaking destinations.</p>
        </div>
        <div class="row g-4">
            <?php if ($conn): ?>
            <?php
            $featuredTours = [];
            $stmt = $conn->prepare("SELECT * FROM tours LIMIT 3");
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $featuredTours[] = $row;
            }
            $stmt->close();

            foreach ($featuredTours as $tour):
                $imagePath = 'defaultTour.jpg';
                switch ($tour['tour_id']) {
                    case 1: $imagePath = 'tour1.jpg'; break;
                    case 2: $imagePath = 'axumBanner.jpg'; break;
                    case 3: $imagePath = 'abuneYemaeta.jpg'; break;
                    case 4: $imagePath = 'the-palace-of-yohannes.jpg'; break;
                    case 5: $imagePath = 'Al-Nejashi-1.jpg'; break;
                    case 6: $imagePath = 'martyrsMonument.jpg'; break;
                    case 7:
                    case 8:
                    case 9: $imagePath = 'wukroLodge.jpg'; break;
                    case 10: $imagePath = 'queenSaba.jpg'; break;
                    case 11: $imagePath = 'debredamo.jpg'; break;
                    case 12: $imagePath = 'wukroLodge.jpg'; break;
                }
?>
            <div class="col-md-4">
                <div class="card-premium tour-card h-100">
                    <div class="card-img-wrapper tour-card-img">
                        <img src="images/<?php echo htmlspecialchars($imagePath); ?>" alt="<?php echo htmlspecialchars($tour['tour_name']); ?>">
                    </div>
                    <div class="card-body-premium">
                        <h5><?php echo htmlspecialchars($tour['tour_name']); ?></h5>
                        <p><?php echo htmlspecialchars(isset($tour['description']) ? $tour['description'] : 'No description available.'); ?></p>
                        <?php if (isset($tour['price'])): ?>
                            <p class="tour-card-price">ETB <?php echo number_format($tour['price']); ?></p>
                        <?php endif; ?>
                        <a href="tour_details.php?id=<?php echo $tour['tour_id']; ?>&image=<?php echo urlencode($imagePath); ?>" class="btn btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <p>Database not configured yet. Please set up the <code>hawelti_db</code> database to see featured tours.</p>
                    <a href="tours.php" class="btn btn-primary">View All Tours</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Content Section -->
<div class="content-section">
    <div class="container py-5">
        <div class="row g-4">
            <!-- Popular Tours Section -->
            <div class="col-md-6">
                <div class="content-card tour-card">
                    <h2>Popular Tours</h2>
                    <p>Discover our top-rated tours and start your adventure through Tigray's ancient wonders.</p>
                    <a href="tours.php" class="btn btn-primary-premium btn-premium">View Tours</a>
                </div>
            </div>
            <!-- Car Rentals Section -->
            <div class="col-md-6">
                <div class="content-card car-card">
                    <h2>Car Rentals</h2>
                    <p>Need a car? Check out our selection of vehicles for rent to explore at your own pace.</p>
                    <a href="cars.php" class="btn btn-primary-premium btn-premium">Rent a Car</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Why Choose Us Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="section-header">
            <span class="kicker">Why Choose Us</span>
            <h2>Experience Tigray with Confidence</h2>
            <p>We make every journey memorable with local expertise and exceptional service.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card-premium h-100 text-center">
                    <div class="card-body-premium">
                        <div class="feature-icon mb-3"><i class="fas fa-users"></i></div>
                        <h5>Local Expert Guides</h5>
                        <p>Knowledgeable guides who know every corner of Tigray's historic sites.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-premium h-100 text-center">
                    <div class="card-body-premium">
                        <div class="feature-icon mb-3"><i class="fas fa-tag"></i></div>
                        <h5>Best Price Guarantee</h5>
                        <p>Competitive rates on tours and car rentals with no hidden fees.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-premium h-100 text-center">
                    <div class="card-body-premium">
                        <div class="feature-icon mb-3"><i class="fas fa-headset"></i></div>
                        <h5>24/7 Customer Support</h5>
                        <p>Our team is always available to assist you before, during, and after your trip.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-premium h-100 text-center">
                    <div class="card-body-premium">
                        <div class="feature-icon mb-3"><i class="fas fa-calendar-check"></i></div>
                        <h5>Flexible Booking</h5>
                        <p>Easy changes and cancellations up to 24 hours before your tour starts.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-5">
    <div class="container">
        <div class="section-header">
            <span class="kicker">Testimonials</span>
            <h2>What Our Travelers Say</h2>
            <p>Hear from our happy customers about their Tigray adventures.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card-premium h-100">
                    <div class="card-body-premium">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://ui-avatars.com/api/?name=Sarah+M&background=8b4513&color=fff" alt="Sarah M" class="rounded-circle me-2" width="40" height="40">
                            <div><h6 class="mb-0">Sarah M.</h6><small class="text-muted">London, UK</small></div>
                        </div>
                        <div class="text-warning mb-2"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p>"The Axum tour was incredible! Our guide knew so much about the obelisks and ancient history. Highly recommended!"</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-premium h-100">
                    <div class="card-body-premium">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://ui-avatars.com/api/?name=James+T&background=8b4513&color=fff" alt="James T" class="rounded-circle me-2" width="40" height="40">
                            <div><h6 class="mb-0">James T.</h6><small class="text-muted">Berlin, Germany</small></div>
                        </div>
                        <div class="text-warning mb-2"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
                        <p>"Renting a car was seamless. The vehicle was clean and well-maintained. Loved exploring at our own pace."</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-premium h-100">
                    <div class="card-body-premium">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://ui-avatars.com/api/?name=Amina+K&background=8b4513&color=fff" alt="Amina K" class="rounded-circle me-2" width="40" height="40">
                            <div><h6 class="mb-0">Amina K.</h6><small class="text-muted">Addis Ababa, Ethiopia</small></div>
                        </div>
                        <div class="text-warning mb-2"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p>"Debredamo monastery was breathtaking. The rock-hewn churches are truly magical. Thank you Hawelti Tours!"</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-5" style="background: var(--primary, #8b4513); color: var(--white, #ffffff);">
    <div class="container text-center">
        <div class="section-header">
            <span class="kicker" style="color: var(--accent, #d2c7b3);">Stay Connected</span>
            <h2>Join Our Newsletter</h2>
            <p>Subscribe to get exclusive offers, travel tips, and updates about Tigray.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <form class="d-flex flex-column flex-sm-row gap-2">
                    <input type="email" class="form-control" placeholder="Enter your email" required>
                    <button type="submit" class="btn btn-primary-premium btn-premium">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
</section>

    <!-- Footer -->
    <?php include 'include/footer.php'; ?>


    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Change Navbar Background on Scroll
        window.addEventListener('scroll', function () {
            const navbar = document.querySelector('.custom-navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>

</body>

</html>