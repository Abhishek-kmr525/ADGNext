<?php
declare(strict_types=1);

require_once __DIR__ . '/app/layout.php';

$user = require_login();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim((string)($_POST['full_name'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $company = trim((string)($_POST['company'] ?? ''));

    if ($fullName === '') {
        $error = 'Full name is required.';
    } else {
        $stmt = db()->prepare('UPDATE users SET full_name = :full_name, phone = :phone, company = :company WHERE id = :id');
        $stmt->execute([
            'full_name' => $fullName,
            'phone' => $phone,
            'company' => $company,
            'id' => (int)$user['id'],
        ]);
        $success = 'Profile updated successfully.';
        $user = require_login();
    }
}

ob_start();
?>
<div class="cs_iconbox cs_style_4 cs_radius_15 position-relative overflow-hidden">
  <div class="cs_iconbox_content cs_radius_15 position-relative">
    <h2 class="cs_fs_30 cs_semibold cs_mb_20">My Profile</h2>
    <?php if ($success): ?><p style="color:#2e7d32;"><?= e($success) ?></p><?php endif; ?>
    <?php if ($error): ?><p style="color:#c62828;"><?= e($error) ?></p><?php endif; ?>
    <form method="post" action="profile.php">
      <div class="mb-3"><label class="form-label">Full Name</label><input class="form-control" type="text" name="full_name" value="<?= e($user['full_name']) ?>" required></div>
      <div class="mb-3"><label class="form-label">Email (read only)</label><input class="form-control" type="email" value="<?= e($user['email']) ?>" readonly></div>
      <div class="mb-3"><label class="form-label">Phone</label><input class="form-control" type="text" name="phone" value="<?= e((string)$user['phone']) ?>"></div>
      <div class="mb-3"><label class="form-label">Company</label><input class="form-control" type="text" name="company" value="<?= e((string)$user['company']) ?>"></div>
      <p class="mb-3">Member since: <strong><?= e((string)$user['created_at']) ?></strong></p>
      <button class="cs_btn cs_style_1 cs_theme_bg_4 cs_fs_14 cs_bold cs_heading_color text-uppercase" type="submit"><span>Save Profile</span></button>
      <a class="cs_btn cs_style_1 cs_outline cs_fs_14 cs_bold cs_heading_color text-uppercase" href="logout.php" style="margin-left:10px;"><span>Logout</span></a>
    </form>
  </div>
</div>
<?php
render_page('Customer Profile', (string)ob_get_clean());
