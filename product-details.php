<?php
declare(strict_types=1);

require_once __DIR__ . '/app/config.php';

$slug = trim((string)($_GET['slug'] ?? ''));
if ($slug === '') {
    http_response_code(404);
    exit('Product not found.');
}

$stmt = db()->prepare('SELECT p.id, p.name, p.slug, p.short_description, p.content_html, p.image_url, p.icon_url, p.cta_url, c.name AS category_name FROM products p LEFT JOIN product_categories c ON c.id = p.category_id WHERE p.slug = :slug AND p.is_active = 1 LIMIT 1');
$stmt->execute(['slug' => $slug]);
$product = $stmt->fetch();
if (!$product) {
    http_response_code(404);
    exit('Product not found.');
}
?>
<!DOCTYPE html>
<html class="no-js" lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= htmlspecialchars((string)($product['short_description'] ?? $product['name']), ENT_QUOTES, 'UTF-8') ?>">
  <meta name="author" content="ADGNext Technologies">
  <link rel="icon" href="assets/img/favicon.png">
  <title><?= htmlspecialchars((string)$product['name'], ENT_QUOTES, 'UTF-8') ?> | ADGNext</title>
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

  <section class="cs_page_heading cs_bg_filed text-center cs_gray_bg_2 position-relative overflow-hidden" data-src="assets/img/page-heading-bg.html">
    <div class="container">
      <h1 class="cs_fs_64 cs_bold cs_mb_8"><?= htmlspecialchars((string)$product['name'], ENT_QUOTES, 'UTF-8') ?></h1>
      <p class="cs_fs_20 cs_heading_color mb-0"><?= htmlspecialchars((string)($product['short_description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
      <ol class="breadcrumb cs_fs_18 cs_heading_font cs_mt_20">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item"><a href="product.html">Products</a></li>
        <li class="breadcrumb-item active"><?= htmlspecialchars((string)$product['name'], ENT_QUOTES, 'UTF-8') ?></li>
      </ol>
    </div>
  </section>

  <section class="position-relative">
    <div class="cs_height_120 cs_height_lg_80"></div>
    <div class="container">
      <div class="row cs_gap_y_40 align-items-center">
        <div class="col-lg-5">
          <div class="cs_card cs_style_2 h-100">
            <div class="cs_card_content">
              <div class="cs_section_heading cs_style_1 cs_mb_24">
                <div class="cs_section_subtitle cs_fs_18 cs_heading_color cs_mb_22">
                  <img src="assets/img/icons/star-1.svg" alt="Star icon">
                  <span><?= htmlspecialchars((string)($product['category_name'] ?? 'Product'), ENT_QUOTES, 'UTF-8') ?></span>
                  <img src="assets/img/icons/star-1.svg" alt="Star icon">
                </div>
                <h2 class="cs_section_title cs_fs_48 cs_semibold"><?= htmlspecialchars((string)$product['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                <p class="mb-0"><?= htmlspecialchars((string)($product['short_description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
              </div>
              <div class="d-flex align-items-center gap-3 mb-4">
                <?php if (!empty($product['icon_url'])): ?>
                  <img src="<?= htmlspecialchars((string)$product['icon_url'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string)$product['name'], ENT_QUOTES, 'UTF-8') ?>" style="width:64px;height:64px;object-fit:contain;">
                <?php endif; ?>
                <a href="<?= htmlspecialchars((string)($product['cta_url'] ?: 'contact.html'), ENT_QUOTES, 'UTF-8') ?>" class="cs_btn cs_style_1 cs_bg_1 cs_fs_14 cs_bold cs_white_color text-uppercase">
                  <span>Book an Appointment</span>
                  <span class="cs_btn_icon"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-7">
          <?php if (!empty($product['image_url'])): ?>
            <div class="cs_card_thumbnail">
              <img src="<?= htmlspecialchars((string)$product['image_url'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string)$product['name'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="cs_height_80 cs_height_lg_60"></div>
      <div class="cs_card cs_style_1 cs_type_3">
        <div class="row">
          <div class="col-12">
            <div class="cs_card_content">
              <?= (string)($product['content_html'] ?: '<p>No product content added yet.</p>') ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="cs_height_120 cs_height_lg_80"></div>
  </section>

  <div id="adgnext-footer"></div>
  <button type="button" aria-label="Scroll to top button" class="cs_scrollup cs_purple_bg cs_white_color cs_radius_100">
    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 10L1.7625 11.7625L8.75 4.7875V20H11.25V4.7875L18.225 11.775L20 10L10 0L0 10Z" fill="currentColor" />
    </svg>
  </button>
  <script src="assets/js/components.js?v=20260306-4"></script>
  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/wow.min.js"></script>
  <script src="assets/js/jquery.slick.min.js"></script>
  <script src="assets/js/isotope.pkgd.min.js"></script>
  <script src="assets/js/odometer.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
