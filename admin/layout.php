<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/auth.php';

function admin_render(string $title, string $active, string $body): void
{
    $user = require_roles(['admin', 'super_admin']);
    $items = [
        'dashboard' => ['label' => 'Dashboard', 'href' => 'dashboard.php', 'icon' => 'fa-gauge-high'],
        'homepage' => [
            'label' => 'Homepage',
            'href' => 'home-brands-list.php',
            'icon' => 'fa-house',
            'children' => [
                'home_brands_list' => ['label' => 'Trusted Brands', 'href' => 'home-brands-list.php'],
                'home_brands_add' => ['label' => 'Add Brand', 'href' => 'home-brands-add.php'],
                'home_stats_list' => ['label' => 'Why Choose Stats', 'href' => 'home-stats-list.php'],
                'home_stats_add' => ['label' => 'Add Stat', 'href' => 'home-stats-add.php'],
            ],
        ],
        'menu' => [
            'label' => 'Menu',
            'href' => 'menu-list.php',
            'icon' => 'fa-bars-staggered',
            'children' => [
                'menu_list' => ['label' => 'All Menus', 'href' => 'menu-list.php'],
                'menu_add' => ['label' => 'Add New', 'href' => 'menu-add.php'],
            ],
        ],
        'pricing' => [
            'label' => 'Pricing',
            'href' => 'pricing-list.php',
            'icon' => 'fa-tags',
            'children' => [
                'pricing_list' => ['label' => 'All Plans', 'href' => 'pricing-list.php'],
                'pricing_add' => ['label' => 'Add New', 'href' => 'pricing-add.php'],
            ],
        ],
        'blog' => [
            'label' => 'Blog',
            'href' => 'blog-list.php',
            'icon' => 'fa-newspaper',
            'children' => [
                'blog_list' => ['label' => 'All Blogs', 'href' => 'blog-list.php'],
                'blog_add' => ['label' => 'Add New', 'href' => 'blog-add.php'],
                'blog_categories' => ['label' => 'Categories', 'href' => 'blog-categories.php'],
            ],
        ],
        'testimonials' => [
            'label' => 'Testimonials',
            'href' => 'testimonials-list.php',
            'icon' => 'fa-comments',
            'children' => [
                'testimonials_list' => ['label' => 'All Testimonials', 'href' => 'testimonials-list.php'],
                'testimonials_add' => ['label' => 'Add New', 'href' => 'testimonials-add.php'],
            ],
        ],
        'faqs' => [
            'label' => 'FAQ',
            'href' => 'faqs-list.php',
            'icon' => 'fa-circle-question',
            'children' => [
                'faqs_list' => ['label' => 'All FAQs', 'href' => 'faqs-list.php'],
                'faqs_add' => ['label' => 'Add New', 'href' => 'faqs-add.php'],
            ],
        ],
        'products' => [
            'label' => 'Products',
            'href' => 'products-list.php',
            'icon' => 'fa-boxes-stacked',
            'children' => [
                'products_list' => ['label' => 'All Products', 'href' => 'products-list.php'],
                'products_add' => ['label' => 'Add New', 'href' => 'products-add.php'],
                'products_categories' => ['label' => 'Categories', 'href' => 'product-categories.php'],
            ],
        ],
        'industries' => [
            'label' => 'Industries',
            'href' => 'industries-list.php',
            'icon' => 'fa-industry',
            'children' => [
                'industries_list' => ['label' => 'All Industries', 'href' => 'industries-list.php'],
                'industries_add' => ['label' => 'Add New', 'href' => 'industries-add.php'],
                'industries_categories' => ['label' => 'Categories', 'href' => 'industry-categories.php'],
            ],
        ],
    ];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | Admin</title>
  <link rel="icon" href="../assets/img/favicon.png">
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/css/fontawesome.min.css">
  <style>
    body { background:#f6f8fc; }
    .admin-shell { min-height:100vh; display:flex; }
    .admin-sidebar { width:260px; background:#111827; color:#e5e7eb; padding:22px 16px; }
    .admin-brand { font-size:22px; font-weight:700; color:#fff; text-decoration:none; display:block; margin-bottom:24px; }
    .admin-nav a { display:flex; align-items:center; gap:10px; color:#c7d2fe; text-decoration:none; padding:10px 12px; border-radius:8px; margin-bottom:6px; }
    .admin-nav a.active, .admin-nav a:hover, .admin-nav button:hover, .admin-nav button.active { background:#1f2937; color:#fff; }
    .admin-nav button { width:100%; border:0; background:transparent; display:flex; align-items:center; justify-content:space-between; gap:10px; color:#c7d2fe; text-decoration:none; padding:10px 12px; border-radius:8px; margin-bottom:6px; text-align:left; }
    .admin-nav .admin-parent-label { display:flex; align-items:center; gap:10px; }
    .admin-nav .admin-caret { transition: transform .2s ease; font-size:12px; }
    .admin-nav .admin-nav-group.open .admin-caret { transform: rotate(180deg); }
    .admin-subnav-wrap { display:none; }
    .admin-nav-group.open .admin-subnav-wrap { display:block; }
    .admin-subnav { margin: 0 0 8px 34px; }
    .admin-subnav a { padding: 7px 10px; font-size: 14px; margin-bottom: 4px; color: #cbd5e1; }
    .admin-subnav a.active, .admin-subnav a:hover { background:#243244; color:#fff; }
    .admin-main { flex:1; padding:24px; }
    .admin-top { background:#fff; border:1px solid #e5e7eb; border-radius:12px; padding:14px 18px; margin-bottom:18px; display:flex; justify-content:space-between; align-items:center; }
    .admin-card { background:#fff; border:1px solid #e5e7eb; border-radius:12px; padding:18px; }
  </style>
</head>
<body>
  <div class="admin-shell">
    <aside class="admin-sidebar">
      <a class="admin-brand" href="dashboard.php">ADGNext Admin</a>
      <nav class="admin-nav">
        <?php foreach ($items as $key => $item): ?>
          <?php $isParentActive = ($active === $key) || (str_starts_with($active, $key . '_')); ?>
          <?php if (!empty($item['children']) && is_array($item['children'])): ?>
            <div class="admin-nav-group <?= $isParentActive ? 'open' : '' ?>">
              <button type="button" class="admin-nav-toggle <?= $isParentActive ? 'active' : '' ?>" data-target="nav-<?= e($key) ?>">
                <span class="admin-parent-label">
                  <i class="fa-solid <?= e($item['icon']) ?>"></i>
                  <span><?= e($item['label']) ?></span>
                </span>
                <i class="fa-solid fa-chevron-down admin-caret"></i>
              </button>
              <div class="admin-subnav-wrap" id="nav-<?= e($key) ?>">
                <div class="admin-subnav">
                  <?php foreach ($item['children'] as $childKey => $child): ?>
                    <a href="<?= e($child['href']) ?>" class="<?= $active === $childKey ? 'active' : '' ?>"><?= e($child['label']) ?></a>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          <?php else: ?>
            <a href="<?= e($item['href']) ?>" class="<?= $isParentActive ? 'active' : '' ?>">
              <i class="fa-solid <?= e($item['icon']) ?>"></i>
              <span><?= e($item['label']) ?></span>
            </a>
          <?php endif; ?>
        <?php endforeach; ?>
      </nav>
    </aside>
    <main class="admin-main">
      <div class="admin-top">
        <div>
          <strong><?= e($title) ?></strong><br>
          <small><?= e((string)$user['email']) ?> (<?= e((string)$user['role']) ?>)</small>
        </div>
        <div>
          <a href="../index.html" class="btn btn-outline-secondary btn-sm">View Site</a>
          <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
      </div>
      <div class="admin-card"><?= $body ?></div>
    </main>
  </div>
  <script>
    (function () {
      var toggles = document.querySelectorAll('.admin-nav-toggle');
      for (var i = 0; i < toggles.length; i++) {
        toggles[i].addEventListener('click', function () {
          var group = this.parentElement;
          var isOpen = group.classList.contains('open');
          var groups = document.querySelectorAll('.admin-nav-group');
          for (var j = 0; j < groups.length; j++) {
            groups[j].classList.remove('open');
            var btn = groups[j].querySelector('.admin-nav-toggle');
            if (btn) btn.classList.remove('active');
          }
          if (!isOpen) {
            group.classList.add('open');
            this.classList.add('active');
          }
        });
      }
    })();
  </script>
</body>
</html>
<?php
}
