<?php
// register.php - Halaman Registrasi THTCareWeb
require_once 'header.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Silakan isi semua kolom yang diperlukan.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif (strlen($username) < 3) {
        $error = 'Username minimal 3 karakter.';
    } else {
        $stmt_check = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt_check->execute([$username, $email]);

        if ($stmt_check->fetch()) {
            $error = 'Username atau email sudah terdaftar. Silakan login.';
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $stmt   = $db->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");

            if ($stmt->execute([$username, $email, $hashed])) {
                $success = 'Registrasi berhasil! Mengarahkan Anda ke beranda...';
                $_SESSION['user_id']  = $db->lastInsertId();
                $_SESSION['username'] = $username;
                echo "<script>setTimeout(function(){ window.location.href = 'index.php'; }, 1200);</script>";
            } else {
                $error = 'Terjadi kesalahan. Silakan coba lagi.';
            }
        }
    }
}
?>

<section class="auth-page">
    <div class="hero-glow" style="top: 15%; right: 25%;"></div>
    <div class="hero-glow" style="bottom: 15%; left: 20%; animation-delay: 3s;"></div>

    <div class="auth-card card-glass animate-on-scroll visible" id="registerPanel">
        <div class="auth-header">
            <div class="auth-icon">📝</div>
            <h2>Buat Akun THTCare</h2>
            <p>Bergabung untuk mengakses edukasi kesehatan gigi dan konten eksklusif THTCare.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="auth-alert alert-danger" id="registerError">
                <span>⚠️</span> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="auth-alert alert-success" id="registerSuccess">
                <span>✅</span> <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST" id="registerForm">
            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control" placeholder="contoh: budi_sehat" required value="<?php echo htmlspecialchars($username ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="contoh: budi@email.com" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 6 karakter" required>
            </div>

            <button type="submit" class="btn btn-primary btn-full" id="btnSubmitRegister">
                Daftar Sekarang
            </button>
        </form>

        <div class="auth-footer">
            <p>Sudah punya akun? <a href="login.php" id="linkToLogin">Masuk di sini</a></p>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>
