<?php
declare(strict_types=1);

require_once __DIR__ . '/app/layout.php';

if (current_user()) {
    header('Location: profile.php');
    exit;
}

$error = '';
$data = [
    'full_name' => trim((string)($_POST['full_name'] ?? '')),
    'email' => trim((string)($_POST['email'] ?? '')),
    'phone' => trim((string)($_POST['phone'] ?? '')),
    'company' => trim((string)($_POST['company'] ?? '')),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    if ($data['full_name'] === '' || $data['email'] === '' || $password === '') {
        $error = 'Full name, email, and password are required.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $exists = db()->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $exists->execute(['email' => $data['email']]);
        if ($exists->fetch()) {
            $error = 'This email is already registered.';
        } else {
            $insert = db()->prepare('INSERT INTO users (full_name, email, phone, company, password_hash) VALUES (:full_name, :email, :phone, :company, :password_hash)');
            $insert->execute([
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'company' => $data['company'],
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            login_user((int)db()->lastInsertId());
            header('Location: profile.php');
            exit;
        }
    }
}

ob_start();
?>
<div class="cs_iconbox cs_style_4 cs_radius_15 position-relative overflow-hidden">
  <div class="cs_iconbox_content cs_radius_15 position-relative">
    <h2 class="cs_fs_30 cs_semibold cs_mb_20">Customer Registration</h2>
    <?php if ($error): ?><p style="color:#c62828;"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="register.php">
      <div class="mb-3"><label class="form-label">Full Name</label><input class="form-control" type="text" name="full_name" value="<?= e($data['full_name']) ?>" required></div>
      <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?= e($data['email']) ?>" required></div>
      <div class="mb-3"><label class="form-label">Phone</label><input class="form-control" type="text" name="phone" value="<?= e($data['phone']) ?>"></div>
      <div class="mb-3"><label class="form-label">Company</label><input class="form-control" type="text" name="company" value="<?= e($data['company']) ?>"></div>
      <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
      <div class="mb-3"><label class="form-label">Confirm Password</label><input class="form-control" type="password" name="confirm_password" required></div>
      <button class="cs_btn cs_style_1 cs_theme_bg_4 cs_fs_14 cs_bold cs_heading_color text-uppercase" type="submit"><span>Create Account</span></button>
    </form>
    <p class="mt-3 mb-0">Already have an account? <a href="login.php">Login</a></p>
  </div>
</div>
<?php
render_page('Customer Register', (string)ob_get_clean());
