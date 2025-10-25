<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us | ArtisHub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background: #f8f9fa; }
header { background: #4a90e2; color: #fff; padding: 20px 0; }
header h1 { margin: 0; font-size: 2rem; text-align: center; }
section { padding: 60px 20px; }
.section-title { text-align: center; margin-bottom: 40px; }
.card { border: none; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s; }
.card:hover { transform: translateY(-8px); box-shadow: 0 12px 24px rgba(0,0,0,0.2); }
.team-img { border-radius: 50%; width: 120px; height: 120px; object-fit: cover; transition: transform 0.3s; }
.team-img:hover { transform: scale(1.1); }
</style>
</head>
<body>

<!-- Header -->
<header data-aos="fade-down">
    <h1>About ArtisHub</h1>
</header>

<!-- Mission Section -->
<section class="bg-light" data-aos="fade-up" data-aos-duration="1000">
    <div class="container">
        <div class="section-title">
            <h2>Our Mission</h2>
            <p>Empowering Ethiopian artisans by connecting them directly with customers worldwide.</p>
        </div>
        <div class="row text-center">
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <i class="fas fa-hand-holding-heart fa-3x mb-3" style="color:#4a90e2;"></i>
                <h4>Support Artisans</h4>
                <p>We help skilled craftspeople sell their products fairly, without middlemen.</p>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-globe fa-3x mb-3" style="color:#4a90e2;"></i>
                <h4>Global Reach</h4>
                <p>Customers from all over the world can access authentic Ethiopian products easily.</p>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                <i class="fas fa-shield-alt fa-3x mb-3" style="color:#4a90e2;"></i>
                <h4>Protect Designs</h4>
                <p>We provide patent & design support to safeguard unique artisan creations.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section data-aos="fade-up" data-aos-duration="1000">
    <div class="container">
        <div class="section-title">
            <h2>Meet Our Team</h2>
            <p>The people behind ArtisHub, dedicated to supporting artisans and customers alike.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-3 text-center mb-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="card p-3">
                    <img src="images/about.jpg" class="team-img mx-auto" alt="Team Member">
                    <h5 class="mt-3">Seble Dagnachew</h5>
                    <p>Founder & CEO</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="card p-3">
                    <img src="images/netsi.jpg" class="team-img mx-auto" alt="Team Member">
                    <h5 class="mt-3">Netsanetm Mulat</h5>
                    <p>Product Manager</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-4" data-aos="zoom-in" data-aos-delay="300">
                <div class="card p-3">
                    <img src="images/gelil.jpg" class="team-img mx-auto" alt="Team Member">
                    <h5 class="mt-3">Gelila Mekonnen</h5>
                    <p>Tech Lead</p>
                </div>
            </div>
              <div class="col-md-3 text-center mb-4" data-aos="zoom-in" data-aos-delay="300">
                <div class="card p-3">
                    <img src="images/mariyam.jpg" class="team-img mx-auto" alt="Team Member">
                    <h5 class="mt-3">Maryam Omar</h5>
                    <p>Administer</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="bg-light" data-aos="fade-up" data-aos-duration="1000">
    <div class="container">
        <div class="section-title">
            <h2>Our Values</h2>
        </div>
        <div class="row text-center">
            <div class="col-md-3 mb-3" data-aos="flip-left" data-aos-delay="100">
                <i class="fas fa-heart fa-2x mb-2" style="color:#4a90e2;"></i>
                <h5>Integrity</h5>
                <p>We maintain honesty and transparency in everything we do.</p>
            </div>
            <div class="col-md-3 mb-3" data-aos="flip-left" data-aos-delay="200">
                <i class="fas fa-lightbulb fa-2x mb-2" style="color:#4a90e2;"></i>
                <h5>Innovation</h5>
                <p>We use technology to empower artisans and improve customer experience.</p>
            </div>
            <div class="col-md-3 mb-3" data-aos="flip-left" data-aos-delay="300">
                <i class="fas fa-users fa-2x mb-2" style="color:#4a90e2;"></i>
                <h5>Community</h5>
                <p>We prioritize building a strong artisan and customer community.</p>
            </div>
            <div class="col-md-3 mb-3" data-aos="flip-left" data-aos-delay="400">
                <i class="fas fa-award fa-2x mb-2" style="color:#4a90e2;"></i>
                <h5>Excellence</h5>
                <p>We strive for high-quality services and authentic artisan products.</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="text-center py-4" style="background:#4a90e2; color:#fff;">
    <p>© 2025 ArtisHub. Empowering Ethiopian Artisans. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
AOS.init({
    duration: 1200,
    once: true, // animation happens only once
});
</script>
</body>
</html>
