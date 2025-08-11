<?php require_once 'config/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Service Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php include "Header.php" ?>

    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">About Trust Creation</h1>
            <p class="hero-subtitle">Building trust through quality service connections</p>
        </div>
    </section>

    <div class="container">
        <div class="card">
            <h2 class="card-title">Our Mission</h2>
            <p>At Trust Creation, we believe in connecting skilled professionals with customers who need reliable
                services. Our platform ensures quality, trust, and satisfaction for both service engineers and
                customers.</p>
        </div>

        <div class="card-grid">
            <div class="card text-center">
                <!-- <div style="font-size: 3rem; margin-bottom: 1rem; color: var(--secondary-color);">🎯</div> -->
                <h3>Our Vision</h3>
                <p>To become the most trusted platform for professional home and business services, ensuring quality and
                    reliability in every interaction.</p>
            </div>
            <div class="card text-center">
                <!-- <div style="font-size: 3rem; margin-bottom: 1rem; color: var(--success-color);">🤝</div> -->
                <h3>Our Values</h3>
                <p>Trust, Quality, Reliability, and Customer Satisfaction are at the core of everything we do.</p>
            </div>
            <div class="card text-center">
                <!-- <div style="font-size: 3rem; margin-bottom: 1rem; color: var(--warning-color);">🚀</div> -->
                <h3>Our Goal</h3>
                <p>To make professional services accessible, affordable, and trustworthy for everyone.</p>
            </div>
        </div>
    </div>

    <script>
        document.querySelector('.nav-toggle').addEventListener('click', function () {
            document.querySelector('.nav-menu').classList.toggle('active');
        });
    </script>
</body>

</html>