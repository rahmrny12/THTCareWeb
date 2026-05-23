<?php
// login.php - Halaman Login THTCareWeb
require_once 'header.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_input = trim($_POST['login_input'] ?? '');
    $password    = $_POST['password'] ?? '';

    if (empty($login_input) || empty($password)) {
        $error = 'Silakan masukkan username/email dan password Anda.';
    } else {
        $stmt = $db->prepare("SELECT id, username, password FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->execute([$login_input, $login_input]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $success = 'Login berhasil! Mengarahkan Anda...';
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            echo "<script>setTimeout(function(){ window.location.href = 'index.php'; }, 1000);</script>";
        } elseif ($user) {
            $error = 'Password salah. Silakan coba lagi.';
        } else {
            $error = 'Akun tidak ditemukan. Silakan daftar terlebih dahulu.';
        }
    }
}
?>

<section class="auth-page">
    <div class="hero-glow" style="top: 20%; left: 30%;"></div>
    <div class="hero-glow" style="bottom: 10%; right: 20%; animation-delay: 2s;"></div>

    <div class="auth-card card-glass animate-on-scroll visible" id="loginPanel">
        <div class="auth-header">
            <div class="auth-icon">🔐</div>
            <h2>Selamat Datang Kembali</h2>
            <p>Masuk ke akun THTCare Anda untuk menyimpan preferensi dan mengakses konten edukasi.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="auth-alert alert-danger" id="loginError">
                <span>⚠️</span> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="auth-alert alert-success" id="loginSuccess">
                <span>✅</span> <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" id="loginForm">
            <div class="form-group">
                <label for="login_input" class="form-label">Username atau Email</label>
                <input type="text" name="login_input" id="login_input" class="form-control" placeholder="contoh: john_doe atau john@email.com" required value="<?php echo htmlspecialchars($login_input ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password Anda" required>
            </div>

            <button type="submit" class="btn btn-primary btn-full" id="btnSubmitLogin">
                Masuk ke Akun
            </button>
        </form>

        <div class="auth-footer">
            <p>Belum punya akun? <a href="register.php" id="linkToRegister">Daftar Gratis</a></p>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>
