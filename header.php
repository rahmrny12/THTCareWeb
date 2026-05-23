<?php
// header.php - Session startup, database inclusion, and navigation
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>THTCare - Edukasi Kesehatan Gigi & Mulut</title>

    <!-- SEO -->
    <meta name="description" content="THTCare adalah portal edukasi kesehatan gigi dan mulut. Dapatkan tips perawatan dan informasi penyakit gigi untuk masyarakat Indonesia.">
    <meta name="keywords" content="kesehatan gigi, kesehatan mulut, sikat gigi, flossing, obat kumur, gigi berlubang, karang gigi, halitosis, THTCare">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>
<body>
    <script>
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark') document.body.classList.add('dark-mode');
    </script>

    <!-- Navbar -->
    <nav class="navbar" id="mainNavbar">
        <div class="container nav-container">
            <a href="index.php" class="logo" id="navLogo">
                <span class="logo-icon">🦷</span> THTCare
            </a>

            <button class="menu-toggle" id="mobileMenuToggle" aria-label="Toggle Menu">
                <span></span><span></span><span></span>
            </button>

            <ul class="nav-links" id="navLinks">
                <li><a href="index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" id="navHome">Beranda</a></li>
                <li><a href="index.php#edukasi" class="nav-link" id="navEdukasi">Edukasi</a></li>
                <li><a href="index.php#masalah" class="nav-link" id="navMasalah">Masalah Gigi</a></li>
            </ul>

            <div class="nav-actions">
                <button class="theme-switch" id="themeToggler" title="Toggle Theme" aria-label="Toggle Theme">
                    <svg class="sun-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M14 12a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <svg class="moon-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                <?php if (isset($_SESSION['username'])): ?>
                    <span class="user-greeting">👋 <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="logout.php" class="btn btn-secondary btn-sm" id="btnLogOut">Keluar</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-secondary btn-sm" id="btnLogIn">Masuk</a>
                    <a href="register.php" class="btn btn-primary btn-sm" id="btnSignUp">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main>
