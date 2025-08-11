<?php require_once 'config/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Service Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include "Header.php" ?>

    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">Contact Us</h1>
            <p class="hero-subtitle">Get in touch with our team <br>
	    The best Service Portal for home needs it us <br>
	    The first Service Portal can select the right person to you <br> 
	</p>
        </div>
    </section>

    <div class="container">
        <div class="card-grid">
            <div class="card">
                <h3 class="card-title">Get in Touch</h3>
                <div style="margin-bottom: 1rem;">
                    <strong>Email:</strong><br>
                    support@serviceportal.com
                </div>
                <div style="margin-bottom: 1rem;">
                    <strong> Phone:</strong><br>
                    +91 99445 00304
                </div>
                <div style="margin-bottom: 1rem;">
                    <strong> Address:</strong><br>
                    123 sitra<br>
                    near PSG CAS<br>
                    COINBATORE,TAMILNADU 641014
                </div>
                <div>
                    <strong> Business Hours:</strong><br>
                    Monday - Friday: 9:00 AM - 6:00 PM<br>
                    Saturday&Sunday: Closed
                </div>
            </div>
            <div class="card">
                <h3 class="card-title">Send us a Message</h3>
                <form>
                    <div class="form-group">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subject</label>
                        <input type="text" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.querySelector('.nav-toggle').addEventListener('click', function() {
            document.querySelector('.nav-menu').classList.toggle('active');
        });
    </script>
</body>
</html>
