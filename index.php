<?php
/**
 * Salon Management System - Landing Page
 */
require_once 'config/config.php';
require_once 'config/database.php';

$contactSuccess = false;
$contactError = '';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_form'])) {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $contactError = 'Invalid request. Please try again.';
    } else {
        $name = sanitize($_POST['name']);
        $email = sanitize($_POST['email']);
        $phone = sanitize($_POST['phone'] ?? '');
        $subject = sanitize($_POST['subject'] ?? 'Contact Form Submission');
        $message = sanitize($_POST['message']);

        if (empty($name) || empty($email) || empty($message)) {
            $contactError = 'Please fill in all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $contactError = 'Please enter a valid email address.';
        } else {
            $db = getDB();
            $sql = "INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)";
            if ($db->execute($sql, [$name, $email, $phone, $subject, $message])) {
                $contactSuccess = true;
            } else {
                $contactError = 'Failed to send message. Please try again.';
            }
        }
    }
}

$page_title = "SalonPro - Modern Salon Management System";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
        <div class="container">
            <a href="index.php" class="navbar-brand">
                <i class="bi bi-scissors"></i>
                SalonPro
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="#features" class="nav-link">Features</a></li>
                    <li class="nav-item"><a href="#services" class="nav-link">Services</a></li>
                    <li class="nav-item"><a href="#testimonials" class="nav-link">Testimonials</a></li>
                    <li class="nav-item"><a href="#contact" class="nav-link">Contact</a></li>
                    <li class="nav-item ms-lg-2">
                        <a href="customer/login.php" class="btn btn-outline-primary me-2">Customer Login</a>
                    </li>
                    <li class="nav-item">
                        <a href="customer/register.php" class="btn btn-primary">Book Now</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="hero-content">
                        <h1 class="hero-title">
                            Transform Your <span>Salon Business</span> with Smart Management
                        </h1>
                        <p class="hero-subtitle">
                            Streamline appointments, manage clients, track inventory, and boost your revenue with our all-in-one salon management solution.
                        </p>
                        <div class="hero-buttons">
                            <a href="customer/register.php" class="btn btn-primary btn-lg">
                                <i class="bi bi-calendar-plus"></i>
                                Book Appointment
                            </a>
                            <a href="#features" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-play-circle"></i>
                                Learn More
                            </a>
                        </div>
                        <div class="mt-4 d-flex align-items-center gap-3">
                            <div class="d-flex">
                                <img src="https://randomuser.me/api/portraits/women/1.jpg" alt="User" class="rounded-circle" style="width: 40px; height: 40px; border: 2px solid white; margin-right: -10px;">
                                <img src="https://randomuser.me/api/portraits/men/2.jpg" alt="User" class="rounded-circle" style="width: 40px; height: 40px; border: 2px solid white; margin-right: -10px;">
                                <img src="https://randomuser.me/api/portraits/women/3.jpg" alt="User" class="rounded-circle" style="width: 40px; height: 40px; border: 2px solid white; margin-right: -10px;">
                            </div>
                            <div>
                                <div class="fw-bold">500+ Salons</div>
                                <small class="text-muted">Trust SalonPro</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                    <div class="hero-image position-relative">
                        <img src="https://images.unsplash.com/photo-1605497788044-5a32c7078486?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8c2Fsb29ufGVufDB8fDB8fHww" alt="Salon Interior" class="img-fluid rounded-4 shadow-lg">
                        <!-- Floating Card 1 -->
                        <div class="position-absolute" style="top: 20%; left: -10%;" data-aos="fade-up" data-aos-delay="400">
                            <div class="card p-3 shadow-lg border-0" style="min-width: 180px; background: linear-gradient(135deg, rgba(255,255,255,0.95), rgba(255,255,255,0.9)); backdrop-filter: blur(10px);">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-success rounded-circle p-2 text-white">
                                        <i class="bi bi-calendar-check"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Today</div>
                                        <small class="text-muted">12 Appointments</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Floating Card 2 -->
                        <div class="position-absolute" style="bottom: 20%; right: -5%;" data-aos="fade-up" data-aos-delay="600">
                            <div class="card p-3 shadow-lg border-0" style="min-width: 200px; background: linear-gradient(135deg, rgba(255,255,255,0.95), rgba(255,255,255,0.9)); backdrop-filter: blur(10px);">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-primary rounded-circle p-2 text-white">
                                        <i class="bi bi-graph-up"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Revenue</div>
                                        <small class="text-success">+25% this month</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Floating Card 3 - New -->
                        <div class="position-absolute" style="top: 60%; left: 5%;" data-aos="fade-up" data-aos-delay="500">
                            <div class="card p-3 shadow-lg border-0" style="min-width: 160px; background: linear-gradient(135deg, rgba(255,255,255,0.95), rgba(255,255,255,0.9)); backdrop-filter: blur(10px);">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-warning rounded-circle p-2 text-white">
                                        <i class="bi bi-star"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">Rating</div>
                                        <small class="text-muted">4.9/5.0</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Background decorative images -->
                        <div class="position-absolute" style="top: 10%; right: 10%; opacity: 0.3;" data-aos="fade-in" data-aos-delay="300">
                            <img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=100&h=100&fit=crop" alt="Haircut" class="rounded-circle" style="width: 80px; height: 80px;">
                        </div>
                        <div class="position-absolute" style="bottom: 10%; left: 10%; opacity: 0.3;" data-aos="fade-in" data-aos-delay="700">
                            <img src="https://images.unsplash.com/photo-1562322140-8baeececf3df?w=100&h=100&fit=crop" alt="Spa" class="rounded-circle" style="width: 60px; height: 60px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="section-padding bg-white">
        <div class="container">
            <div class="text-center section-title" data-aos="fade-up">
                <span class="badge badge-primary mb-3">Features</span>
                <h2>Everything You Need to Run Your Salon</h2>
                <p class="text-muted mx-auto" style="max-width: 600px;">
                    Powerful tools designed specifically for salon owners, managers, and staff to streamline operations and grow business.
                </p>
            </div>
            <div class="row g-4 mt-4">
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card feature-card h-100">
                        <div class="feature-icon">
                            <i class="bi bi-calendar-week"></i>
                        </div>
                        <h4 class="feature-title">Smart Scheduling</h4>
                        <p class="feature-text">Easy appointment booking with automatic conflict detection and real-time availability updates.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card feature-card h-100">
                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h4 class="feature-title">Client Management</h4>
                        <p class="feature-text">Keep track of client history, preferences, and contact info for personalized service.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card feature-card h-100">
                        <div class="feature-icon">
                            <i class="bi bi-person-workspace"></i>
                        </div>
                        <h4 class="feature-title">Staff Management</h4>
                        <p class="feature-text">Manage schedules, commissions, and performance metrics for your team.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="card feature-card h-100">
                        <div class="feature-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <h4 class="feature-title">Inventory Control</h4>
                        <p class="feature-text">Track products, get low stock alerts, and manage suppliers efficiently.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="card feature-card h-100">
                        <div class="feature-icon">
                            <i class="bi bi-credit-card"></i>
                        </div>
                        <h4 class="feature-title">Payment Processing</h4>
                        <p class="feature-text">Accept multiple payment methods and generate professional invoices instantly.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="600">
                    <div class="card feature-card h-100">
                        <div class="feature-icon">
                            <i class="bi bi-bar-chart-line"></i>
                        </div>
                        <h4 class="feature-title">Analytics & Reports</h4>
                        <p class="feature-text">Get insights into revenue, popular services, peak hours, and staff performance.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section-padding">
        <div class="container">
            <div class="text-center section-title" data-aos="fade-up">
                <span class="badge badge-primary mb-3">Services</span>
                <h2>Manage All Your Salon Services</h2>
                <p class="text-muted mx-auto" style="max-width: 600px;">
                    From haircuts to spa treatments, organize and price all your services in one place.
                </p>
            </div>
            <div class="row g-4 mt-4">
                <?php
                $services = [
                    ['name' => 'Hircuts & Stylinga', 'price' => 'From $25', 'image' => 'https://doshairsalon.com/wp-content/uploads/2024/07/Womens-Haircut.webp'],
                    ['name' => 'Hair Coloring', 'price' => 'From $80', 'image' => 'https://www.bodycraft.co.in/hubfs/Imported_Blog_Media/high-angle-little-girl-getting-her-hair-dyed-1-1.jpg'],
                    ['name' => 'Nail Services', 'price' => 'From $25', 'image' => 'data:image/jpeg;base64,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'],
                    ['name' => 'Skin Care', 'price' => 'From $50', 'image' => 'https://www.shutterstock.com/shutterstock/videos/3752752551/thumb/4.jpg?ip=x480'],
                    ['name' => 'Makeup', 'price' => 'From $45', 'image' => 'https://alliescosmetics.com/cdn/shop/products/Namnlosdesign_2.png?v=1661332509'],
                    ['name' => 'Spa & Wellness', 'price' => 'From $60', 'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRz_TwIMOOhKMkhpGBaDmRnPEAWOPwbDNB8rw&s'],
                ];
                foreach ($services as $index => $service): ?>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                    <div class="card service-card">
                        <img src="<?= $service['image'] ?>" alt="<?= $service['name'] ?>">
                        <div class="service-overlay">
                            <h4 class="service-name"><?= $service['name'] ?></h4>
                            <span class="service-price"><?= $service['price'] ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section section-padding">
        <div class="container">
            <div class="row">
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-item">
                        <div class="stat-number" data-count="500">500+</div>
                        <div class="stat-label">Active Salons</div>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-item">
                        <div class="stat-number" data-count="50000">50K+</div>
                        <div class="stat-label">Appointments</div>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-item">
                        <div class="stat-number" data-count="100000">100K+</div>
                        <div class="stat-label">Happy Clients</div>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-item">
                        <div class="stat-number" data-count="99">99%</div>
                        <div class="stat-label">Satisfaction</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="section-padding bg-white">
        <div class="container">
            <div class="text-center section-title" data-aos="fade-up">
                <span class="badge badge-primary mb-3">Testimonials</span>
                <h2>Loved by Salon Owners</h2>
                <p class="text-muted mx-auto" style="max-width: 600px;">
                    See what salon professionals are saying about SalonPro.
                </p>
            </div>
            <div class="row g-4 mt-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card testimonial-card h-100">
                        <div class="mb-3">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </div>
                        <p class="testimonial-text">"SalonPro transformed how we manage our salon. The appointment system alone has saved us hours every week. Highly recommended!"</p>
                        <div class="testimonial-author">
                            <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Sarah" class="testimonial-avatar">
                            <div>
                                <div class="testimonial-name">Sarah Johnson</div>
                                <div class="testimonial-role">Owner, Style Studio</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card testimonial-card h-100">
                        <div class="mb-3">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </div>
                        <p class="testimonial-text">"The inventory management feature is a game-changer. We never run out of products anymore and the low stock alerts are incredibly helpful."</p>
                        <div class="testimonial-author">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Michael" class="testimonial-avatar">
                            <div>
                                <div class="testimonial-name">Michael Chen</div>
                                <div class="testimonial-role">Manager, Luxe Salon</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card testimonial-card h-100">
                        <div class="mb-3">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </div>
                        <p class="testimonial-text">"Beautiful interface and so easy to use. My staff learned it in no time. The reports help me make better business decisions."</p>
                        <div class="testimonial-author">
                            <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Emily" class="testimonial-avatar">
                            <div>
                                <div class="testimonial-name">Emily Rodriguez</div>
                                <div class="testimonial-role">Owner, Beauty Haven</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section-padding">
        <div class="container">
            <div class="card bg-gradient-primary text-white p-5" data-aos="fade-up">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h2 class="mb-3">Ready to Transform Your Salon?</h2>
                        <p class="mb-0 opacity-75">Join hundreds of salon owners who have already streamlined their operations with SalonPro.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                        <a href="register.php" class="btn btn-light btn-lg">
                            <i class="bi bi-rocket-takeoff me-2"></i>
                            Start Free Trial
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section-padding bg-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-6" data-aos="fade-right">
                    <span class="badge badge-primary mb-3">Contact</span>
                    <h2>Get in Touch</h2>
                    <p class="text-muted mb-4">Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
                    
                    <div class="d-flex gap-3 mb-4">
                        <div class="bg-primary rounded-circle p-3 text-white">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Address</h6>
                            <p class="text-muted mb-0">123 Beauty Street, Karachi, Pakistan</p>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-3 mb-4">
                        <div class="bg-primary rounded-circle p-3 text-white">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Email</h6>
                            <p class="text-muted mb-0">info@salonpro.com</p>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-3">
                        <div class="bg-primary rounded-circle p-3 text-white">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Phone</h6>
                            <p class="text-muted mb-0">+92 21 12345678</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="card p-4">
                        <?php if ($contactSuccess): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>
                            Thank you! Your message has been sent successfully. We'll get back to you soon.
                        </div>
                        <?php endif; ?>

                        <?php if ($contactError): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-circle me-2"></i>
                            <?= $contactError ?>
                        </div>
                        <?php endif; ?>

                        <form method="POST" action="#contact">
                            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                            <input type="hidden" name="contact_form" value="1">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="name" class="form-control" placeholder="John Doe" required value="<?= $_POST['name'] ?? '' ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" name="phone" class="form-control" placeholder="+92 300 1234567" value="<?= $_POST['phone'] ?? '' ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="email" class="form-control" placeholder="john@example.com" required value="<?= $_POST['email'] ?? '' ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Subject</label>
                                    <input type="text" name="subject" class="form-control" placeholder="How can we help?" value="<?= $_POST['subject'] ?? '' ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Message *</label>
                                    <textarea name="message" class="form-control" rows="4" placeholder="Your message..." required><?= $_POST['message'] ?? '' ?></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-send me-2"></i>
                                        Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4 text-light">
                <div class="col-lg-4">
                    <h4 class="mb-3">
                        <i class="bi bi-scissors me-2"></i>
                        SalonPro
                    </h4>
                    <p class="text-light opacity-75">Modern salon management system designed to streamline your business operations and enhance client experiences.</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="text-white"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-twitter fs-5"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-linkedin fs-5"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h6 class="mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#features" class="text-light opacity-75 text-decoration-none">Features</a></li>
                        <li class="mb-2"><a href="#services" class="text-light opacity-75 text-decoration-none">Services</a></li>
                        <li class="mb-2"><a href="#testimonials" class="text-light opacity-75 text-decoration-none">Testimonials</a></li>
                        <li class="mb-2"><a href="#contact" class="text-light opacity-75 text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h6 class="mb-3">Support</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-light opacity-75 text-decoration-none">Help Center</a></li>
                        <li class="mb-2"><a href="#" class="text-light opacity-75 text-decoration-none">Documentation</a></li>
                        <li class="mb-2"><a href="#" class="text-light opacity-75 text-decoration-none">Video Tutorials</a></li>
                        <li class="mb-2"><a href="#" class="text-light opacity-75 text-decoration-none">Community</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4">
                    <h6 class="mb-3">Newsletter</h6>
                    <p class="text-light opacity-75">Subscribe to get updates and tips for your salon business.</p>
                    <form class="d-flex gap-2">
                        <input type="email" class="form-control bg-dark text-light border-secondary" placeholder="Enter your email">
                        <button class="btn btn-primary">
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>
            <hr class="my-4 border-secondary">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 text-light opacity-75">&copy; 2024 SalonPro. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="text-light opacity-75 me-3 text-decoration-none">Privacy Policy</a>
                    <a href="#" class="text-light opacity-75 text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-out',
            once: true
        });
        
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('mainNav');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>
