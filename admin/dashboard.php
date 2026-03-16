<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';

$user = require_roles(['admin', 'super_admin']);

try {
    $headerCount = (int) db()->query("SELECT COUNT(*) FROM menu_items WHERE location='header' AND is_active=1")->fetchColumn();
    $footerCount = (int) db()->query("SELECT COUNT(*) FROM menu_items WHERE location='footer' AND is_active=1")->fetchColumn();
    $brandCount = (int) db()->query("SELECT COUNT(*) FROM home_brands WHERE is_active=1")->fetchColumn();
    $homeStatsCount = (int) db()->query("SELECT COUNT(*) FROM homepage_stats WHERE is_active=1")->fetchColumn();
    $pricingCount = (int) db()->query("SELECT COUNT(*) FROM pricing_plans WHERE is_active=1")->fetchColumn();
    $blogCount = (int) db()->query("SELECT COUNT(*) FROM blog_posts WHERE is_active=1")->fetchColumn();
    $testimonialCount = (int) db()->query("SELECT COUNT(*) FROM testimonials WHERE is_active=1")->fetchColumn();
    $faqCount = (int) db()->query("SELECT COUNT(*) FROM faqs WHERE is_active=1")->fetchColumn();
    $productCount = (int) db()->query("SELECT COUNT(*) FROM products WHERE is_active=1")->fetchColumn();
    $industryCount = (int) db()->query("SELECT COUNT(*) FROM industries WHERE is_active=1")->fetchColumn();
    $userCount = (int) db()->query("SELECT COUNT(*) FROM users")->fetchColumn();
} catch (Throwable $e) {
    $headerCount = 0;
    $footerCount = 0;
    $brandCount = 0;
    $homeStatsCount = 0;
    $pricingCount = 0;
    $blogCount = 0;
    $testimonialCount = 0;
    $faqCount = 0;
    $productCount = 0;
    $industryCount = 0;
    $userCount = 0;
}

ob_start();
?>
<h2 class="h4 mb-3">Welcome, <?= e((string)$user['full_name']) ?></h2>
<p class="mb-4">Use the sidebar to manage global website navigation. Header and footer menus are database-driven.</p>
<div class="row g-3">
  <div class="col-md-2"><div class="p-3 border rounded-3"><strong>Header Items</strong><div class="display-6"><?= $headerCount ?></div></div></div>
  <div class="col-md-2"><div class="p-3 border rounded-3"><strong>Footer Items</strong><div class="display-6"><?= $footerCount ?></div></div></div>
  <div class="col-md-2"><div class="p-3 border rounded-3"><strong>Trusted Brands</strong><div class="display-6"><?= $brandCount ?></div></div></div>
  <div class="col-md-2"><div class="p-3 border rounded-3"><strong>Homepage Stats</strong><div class="display-6"><?= $homeStatsCount ?></div></div></div>
  <div class="col-md-2"><div class="p-3 border rounded-3"><strong>Active Plans</strong><div class="display-6"><?= $pricingCount ?></div></div></div>
  <div class="col-md-2"><div class="p-3 border rounded-3"><strong>Blog Posts</strong><div class="display-6"><?= $blogCount ?></div></div></div>
  <div class="col-md-2"><div class="p-3 border rounded-3"><strong>Testimonials</strong><div class="display-6"><?= $testimonialCount ?></div></div></div>
  <div class="col-md-2"><div class="p-3 border rounded-3"><strong>FAQs</strong><div class="display-6"><?= $faqCount ?></div></div></div>
  <div class="col-md-2"><div class="p-3 border rounded-3"><strong>Products</strong><div class="display-6"><?= $productCount ?></div></div></div>
  <div class="col-md-2"><div class="p-3 border rounded-3"><strong>Industries</strong><div class="display-6"><?= $industryCount ?></div></div></div>
  <div class="col-md-12"><div class="p-3 border rounded-3"><strong>Total Users</strong><div class="display-6"><?= $userCount ?></div></div></div>
</div>
<div class="mt-4">
  <a class="btn btn-primary" href="menu-list.php">Go to Menu Manager</a>
  <a class="btn btn-outline-warning" href="home-brands-list.php">Go to Homepage Manager</a>
  <a class="btn btn-outline-primary" href="pricing-list.php">Go to Pricing Manager</a>
  <a class="btn btn-outline-dark" href="blog-list.php">Go to Blog Manager</a>
  <a class="btn btn-outline-info" href="testimonials-list.php">Go to Testimonials</a>
  <a class="btn btn-outline-secondary" href="faqs-list.php">Go to FAQ</a>
  <a class="btn btn-outline-success" href="products-list.php">Go to Products</a>
  <a class="btn btn-outline-secondary" href="industries-list.php">Go to Industries</a>
</div>
<?php
admin_render('Dashboard', 'dashboard', (string) ob_get_clean());
