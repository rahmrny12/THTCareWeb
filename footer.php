    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h4>🦷 THTCare</h4>
                    <p class="footer-desc">
                        Portal edukasi kesehatan gigi dan mulut berbasis web. Menyediakan informasi perawatan dan panduan kesehatan gigi untuk masyarakat Indonesia.
                    </p>
                </div>

                <div class="footer-column">
                    <h5>Edukasi</h5>
                    <ul class="footer-links">
                        <li><a href="index.php#edukasi" class="footer-link">Cara Menjaga Kesehatan</a></li>
                        <li><a href="index.php#masalah" class="footer-link">Masalah Gigi & Mulut</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h5>Navigasi</h5>
                    <ul class="footer-links">
                        <li><a href="index.php" class="footer-link">Beranda</a></li>
                        <?php if (!isset($_SESSION['user_id'])): ?>
                            <li><a href="login.php" class="footer-link">Masuk</a></li>
                            <li><a href="register.php" class="footer-link">Daftar Akun</a></li>
                        <?php else: ?>
                            <li><a href="logout.php" class="footer-link">Keluar</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> THTCare. Hak cipta dilindungi.</p>
                <p>Dibuat dengan ❤️ untuk Kesehatan Gigi Indonesia</p>
            </div>
        </div>
    </footer>

    <script>
        // Theme toggle
        const themeToggler = document.getElementById('themeToggler');
        if (themeToggler) {
            themeToggler.addEventListener('click', () => {
                document.body.classList.toggle('dark-mode');
                localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
            });
        }

        // Mobile menu
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const navLinks = document.getElementById('navLinks');
        if (mobileMenuToggle && navLinks) {
            mobileMenuToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                navLinks.classList.toggle('active');
                mobileMenuToggle.classList.toggle('active');
            });
            document.addEventListener('click', (e) => {
                if (!navLinks.contains(e.target) && !mobileMenuToggle.contains(e.target)) {
                    navLinks.classList.remove('active');
                    mobileMenuToggle.classList.remove('active');
                }
            });
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href*="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href.includes('#') && (href.startsWith('#') || href.startsWith('index.php#'))) {
                    const targetId = href.split('#')[1];
                    const target = document.getElementById(targetId);
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        // Close mobile menu
                        if (navLinks) navLinks.classList.remove('active');
                        if (mobileMenuToggle) mobileMenuToggle.classList.remove('active');
                    }
                }
            });
        });

        // Scroll-driven animations (Intersection Observer)
        const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));

        // Navbar scroll effect
        let lastScroll = 0;
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('mainNavbar');
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>
