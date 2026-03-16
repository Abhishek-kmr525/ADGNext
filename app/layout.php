<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function render_page(string $title, string $contentHtml): void
{
    $user = current_user();
    ?>
<!DOCTYPE html>
<html class="no-js" lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?></title>
  <link rel="icon" href="assets/img/favicon.png">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/fontawesome.min.css">
  <link rel="stylesheet" href="assets/css/animate.css">
  <link rel="stylesheet" href="assets/css/odometer.css">
  <link rel="stylesheet" href="assets/css/slick.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="cs_preloader cs_white_bg"><div class="cs_preloader_in position-relative"><span></span></div></div>
  <div id="adgnext-header"></div>

  <section class="cs_page_heading cs_bg_filed text-center cs_gray_bg_2 position-relative overflow-hidden" data-src="assets/img/hero-bg-3.svg">
    <div class="container">
      <h1 class="cs_fs_64 cs_bold cs_mb_8"><?= e($title) ?></h1>
      <?php if ($user): ?>
        <p class="cs_fs_20 cs_heading_color mb-0">
          Logged in as <?= e($user['email']) ?> (<?= e($user['role']) ?>)
          | <a href="profile.php">Profile</a>
          <?php if (in_array($user['role'], ['admin', 'super_admin'], true)): ?>
            | <a href="admin/dashboard.php">Admin Panel</a>
          <?php endif; ?>
          | <a href="logout.php">Logout</a>
        </p>
      <?php endif; ?>
    </div>
  </section>

  <section>
    <div class="cs_height_80"></div>
    <div class="container" style="max-width:760px;">
      <?= $contentHtml ?>
    </div>
    <div class="cs_height_80"></div>
  </section>

  <div id="adgnext-footer"></div>
  <script src="assets/js/components.js"></script>
  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
<?php
}
