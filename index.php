<?php $page_title = "Barangay San Juan - Facility Booking System"; include 'includes/header.php'; ?>
<main class="main">
    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to Barangay San Juan</h1>
            <p>Facility Booking & Certificate Request System</p>
            <div class="hero-buttons">
                <a href="book/facilities.php" class="btn btn-primary">
                    <i class="fas fa-calendar-plus"></i> Book Facilities
                </a>
                <a href="book/certificates.php" class="btn btn-secondary">
                    <i class="fas fa-file-certificate"></i> Request Certificates
                </a>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <h2>What We Offer</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <i class="fas fa-basketball-ball"></i>
                    <h3>Basketball Court</h3>
                    <p>Book our covered basketball court for sports events and practices.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-users"></i>
                    <h3>Multipurpose Hall</h3>
                    <p>Perfect for meetings, seminars, and community gatherings.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-volume-up"></i>
                    <h3>Sound System</h3>
                    <p>High-quality audio equipment for events and programs.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-truck"></i>
                    <h3>Barangay Vehicles</h3>
                    <p>Book vehicles for official barangay use and emergencies.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="certificates">
        <div class="container">
            <h2>Certificate Services</h2>
            <div class="certificate-grid">
                <div class="certificate-item">
                    <i class="fas fa-id-card"></i>
                    <h3>Barangay Clearance</h3>
                </div>
                <div class="certificate-item">
                    <i class="fas fa-id-badge"></i>
                    <h3>Barangay ID</h3>
                </div>
                <div class="certificate-item">
                    <i class="fas fa-hand-holding-usd"></i>
                    <h3>Certificate of Indigency</h3>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>