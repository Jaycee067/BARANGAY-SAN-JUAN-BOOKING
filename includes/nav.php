<nav class="nav">
    <a href="../index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
        <i class="fas fa-home"></i> Home
    </a>
    <a href="../book/facilities.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'facilities.php' ? 'active' : ''; ?>">
        <i class="fas fa-calendar-plus"></i> Book Facilities
    </a>
    <a href="../book/certificates.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'certificates.php' ? 'active' : ''; ?>">
        <i class="fas fa-file-certificate"></i> Certificates
    </a>
    <a href="../admin/" class="admin-link">
        <i class="fas fa-user-shield"></i> Admin
    </a>
</nav>