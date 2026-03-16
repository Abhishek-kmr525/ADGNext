<?php
declare(strict_types=1);

require_once __DIR__ . '/app/layout.php';

if (current_user()) {
    $u = current_user();
    if ($u && in_array($u['role'], ['admin', 'super_admin'], true)) {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: profile.php');
    }
    exit;
}

$error = '';
$email = trim((string)($_POST['email'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string)($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Email and password are required.';
    } else {
        $stmt = db()->prepare('SELECT id, password_hash, role FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        if ($row && password_verify($password, $row['password_hash'])) {
            login_user((int)$row['id']);
            if (in_array($row['role'], ['admin', 'super_admin'], true)) {
                header('Location: admin/dashboard.php');
            } else {
                header('Location: profile.php');
            }
            exit;
        }

        $error = 'Invalid login credentials.';
    }
}

ob_start();
?>
<div class="cs_iconbox cs_style_4 cs_radius_15 position-relative overflow-hidden">
  <div class="cs_iconbox_content cs_radius_15 position-relative">
    <h2 class="cs_fs_30 cs_semibold cs_mb_20">Customer Login</h2>
    <?php if ($error): ?><p style="color:#c62828;"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="login.php">
      <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?= e($email) ?>" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
      <button class="cs_btn cs_style_1 cs_theme_bg_4 cs_fs_14 cs_bold cs_heading_color text-uppercase" type="submit"><span>Login</span></button>
    </form>
    <p class="mt-3 mb-0">New customer? <a href="register.php">Create an account</a></p>
  </div>
</div>
<?php
render_page('Customer Login', (string)ob_get_clean());
