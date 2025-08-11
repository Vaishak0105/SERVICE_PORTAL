<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Engineer Portal - Trust Creation</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php include "Header.php" ?>


    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">Professional Service Engineers at Your Doorstep</h1>
            <p class="hero-subtitle">Connect with trusted professionals for all your home and business service needs.
                Quality work, reliable service, guaranteed satisfaction.</p>
            <div style="margin-top: 2rem;">
                <a href="user/register.php" class="btn btn-primary">Book a Service</a>
                <a href="engineer/register.php" class="btn btn-outline ">Join as Engineer</a>
            </div>
        </div>
    </section>

    <!-- Services Overview -->
    <div class="container">
        <div class="text-center mb-3">
            <h2 style="color: var(--primary-color); font-size: 2.5rem; margin-bottom: 1rem;">Our Services</h2>
            <p style="color: var(--light-text); font-size: 1.1rem;">Professional services you can trust</p>
        </div>

        <div class="card-grid">
            <div class="card text-center">
                <div style="font-size: 3rem; margin-bottom: 1rem;">
                    <img src="assets/images/elec.jpg" width="100%" />
                </div>
                <h3 class="card-title">Electrical Services</h3>
                <p>Professional electrical installations, repairs, and maintenance services for homes and businesses.
                </p>
            </div>
            <div class="card text-center">
                <div style="font-size: 3rem; margin-bottom: 1rem;"> 
                    <img src="assets/images/plumber.jpg" width="100%" />
                </div>
                <h3 class="card-title">Plumbing Services</h3>
                <p>Complete plumbing solutions including repairs, installations, and emergency services.</p>
            </div>
            <div class="card text-center">
                <div style="font-size: 3rem; margin-bottom: 1rem;"> 
                    <img src="assets/images/home.jpg"  width="100%"/>
            </div>
                <h3 class="card-title">Home Appliances</h3>
                <p>Expert repair and maintenance services for all types of home appliances.</p>
            </div>
            <div class="card text-center">
                <div style="font-size: 3rem; margin-bottom: 1rem;"> 
                    <img src="assets/images/painte.jpg"  width="100%"/>
                </div>
                <h3 class="card-title">Painting Services</h3>
                <p>Professional interior and exterior painting services with quality materials.</p>
            </div>
            <div class="card text-center">
                <div style="font-size: 3rem; margin-bottom: 1rem;"> 
                    <img src="assets/images/mech.jpg"  width="100%"/>
                </div>
                <h3 class="card-title">Mechanical Services</h3>
                <p>Skilled mechanical repair and maintenance services for various equipment.</p>
            </div>
        </div>

        <!-- Why Choose Us -->
        <div class="card">
            <div class="card-header text-center">
                <h2 class="card-title">Why Choose Our Platform?</h2>
            </div>
            <div class="card-grid">
                <div class="text-center">
                    <div style="font-size: 2rem; margin-bottom: 1rem; color: var(--success-color);">✓</div>
                    <h4>Verified Engineers</h4>
                    <p>All our service engineers are verified and experienced professionals.</p>
                </div>
                <div class="text-center">
                    <div style="font-size: 2rem; margin-bottom: 1rem; color: var(--success-color);">🛡️</div>
                    <h4>Quality Guarantee</h4>
                    <p>We guarantee quality work and customer satisfaction on all services.</p>
                </div>
                <div class="text-center">
                    <div style="font-size: 2rem; margin-bottom: 1rem; color: var(--success-color);">⏰</div>
                    <h4>Quick Response</h4>
                    <p>Fast response times and flexible scheduling to meet your needs.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mobile navigation toggle
        document.querySelector('.nav-toggle').addEventListener('click', function () {
            document.querySelector('.nav-menu').classList.toggle('active');
        });
    </script>
</body>

</html>