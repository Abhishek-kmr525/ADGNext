<?php
declare(strict_types=1);

require_once __DIR__ . '/app/config.php';

$slug = trim((string)($_GET['slug'] ?? ''));
if ($slug === '') {
    http_response_code(404);
    exit('Post not found.');
}

$postStmt = db()->prepare('
    SELECT
      p.id,
      p.title,
      p.slug,
      p.category_id,
      COALESCE(c.name, p.category) AS category,
      p.author_name,
      p.published_on,
      p.image_url,
      p.excerpt,
      p.content_html
    FROM blog_posts p
    LEFT JOIN blog_categories c ON c.id = p.category_id
    WHERE p.slug = :slug AND p.is_active = 1
    LIMIT 1
');
$postStmt->execute(['slug' => $slug]);
$post = $postStmt->fetch();

if (!$post) {
    http_response_code(404);
    exit('Post not found.');
}

$categoryRows = db()->query('
    SELECT c.name AS category, COUNT(p.id) AS total
    FROM blog_categories c
    LEFT JOIN blog_posts p ON p.category_id = c.id AND p.is_active = 1
    WHERE c.is_active = 1
    GROUP BY c.id, c.name
    HAVING COUNT(p.id) > 0
    ORDER BY c.sort_order ASC, c.name ASC
')->fetchAll();
$recentStmt = db()->prepare('
    SELECT slug, title, published_on, image_url
    FROM blog_posts
    WHERE is_active = 1 AND id <> :id
    ORDER BY published_on DESC, id DESC
    LIMIT 4
');
$recentStmt->execute(['id' => (int)$post['id']]);
$recentPosts = $recentStmt->fetchAll();

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$fullDate = date('d M, Y', strtotime((string)$post['published_on']));
$day = date('d', strtotime((string)$post['published_on']));
$month = date('M', strtotime((string)$post['published_on']));

$tags = [];
foreach ($categoryRows as $row) {
    $category = trim((string)$row['category']);
    if ($category !== '') {
        $tags[] = $category;
    }
}
if (!$tags) {
    $tags = [(string)$post['category']];
}
?>
<!DOCTYPE html>
<html class="no-js" lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= h((string)($post['excerpt'] ?: $post['title'])) ?>">
  <meta name="author" content="ADGNext Technologies">
  <link rel="icon" href="assets/img/favicon.png">
  <title><?= h((string)$post['title']) ?> | ADGNext Blog</title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/fontawesome.min.css">
  <link rel="stylesheet" href="assets/css/animate.css">
  <link rel="stylesheet" href="assets/css/odometer.css">
  <link rel="stylesheet" href="assets/css/slick.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .adg-blog-details-hero { height: 610px; padding: 300px 0 95px; }
    .adg-blog-details-hero .breadcrumb { margin-top: 18px; }
    .adg-post-content img { border-radius: 12px; }
    .adg-post-content h2 { margin-top: 26px; margin-bottom: 14px; }
    .adg-post-content h3 { margin-top: 24px; margin-bottom: 12px; }
    .adg-post-content p { font-size: 17px; line-height: 1.82; color: #4b5563; }
    .adg-sidebar-note { font-size: 14px; color: #64748b; }
    .adg-search-input { width: 100%; }
    @media (max-width: 991px) {
      .adg-blog-details-hero { height: 500px; padding: 230px 0 80px; }
    }
  </style>
</head>
<body>
  <div class="cs_preloader cs_white_bg"><div class="cs_preloader_in position-relative"><span></span></div></div>
  <div id="adgnext-header"></div>

  <section class="cs_page_heading adg-blog-details-hero cs_bg_filed text-center cs_gray_bg_2 position-relative overflow-hidden" data-src="assets/img/hero-bg-3.svg">
    <div class="container">
      <h1 class="cs_fs_64 cs_bold cs_mb_8">Blog Details</h1>
      <ol class="breadcrumb cs_fs_18 cs_heading_font">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item"><a href="blog.html">Blog</a></li>
        <li class="breadcrumb-item active">Blog Details</li>
      </ol>
    </div>
  </section>

  <section>
    <div class="cs_height_120 cs_height_lg_80"></div>
    <div class="container">
      <div class="row cs_row_gap_30 cs_gap_y_60">
        <aside class="col-xl-4 col-lg-5">
          <div class="cs_sidebar cs_style_1 cs_type_1">
            <div class="cs_sidebar_widget cs_gray_bg cs_radius_10">
              <h3 class="cs_sidebar_widget_title cs_fs_22 cs_semibold cs_mb_22">Search</h3>
              <form class="cs_search cs_white_bg position-relative" onsubmit="return false;">
                <input class="adg-search-input" type="text" placeholder="Search in blog list from Blog page">
                <button class="cs_search_button cs_center cs_blue_bg cs_white_color" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
              </form>
              <p class="adg-sidebar-note mt-2 mb-0">Use Blog page for full search/filter.</p>
            </div>

            <div class="cs_sidebar_widget cs_gray_bg cs_radius_10">
              <h3 class="cs_sidebar_widget_title cs_fs_22 cs_semibold cs_mb_22">Categories</h3>
              <ul class="cs_service_category_list cs_heading_color cs_heading_font cs_mp_0">
                <?php foreach ($categoryRows as $row): ?>
                  <li>
                    <a href="blog.html">
                      <span><?= h((string)$row['category']) ?></span>
                      <span>(<?= (int)$row['total'] ?>)</span>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>

            <div class="cs_sidebar_widget cs_gray_bg cs_radius_10">
              <h3 class="cs_sidebar_widget_title cs_fs_22 cs_semibold cs_mb_22">Recent Posts</h3>
              <div class="cs_recent_post_wrapper">
                <?php foreach ($recentPosts as $recent): ?>
                  <div class="cs_recent_post">
                    <a class="cs_recent_post_thumb cs_radius_10" href="blog-details.php?slug=<?= h((string)$recent['slug']) ?>">
                      <img src="<?= h((string)$recent['image_url']) ?>" alt="Recent post image">
                    </a>
                    <div class="cs_recent_post_right">
                      <div class="cs_post_meta cs_fs_14 cs_mb_9">
                        <i class="fa-solid fa-calendar-alt"></i><?= h(date('d M, Y', strtotime((string)$recent['published_on']))) ?>
                      </div>
                      <h3 class="cs_fs_16 cs_bold mb-0">
                        <a href="blog-details.php?slug=<?= h((string)$recent['slug']) ?>"><?= h((string)$recent['title']) ?></a>
                      </h3>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="cs_sidebar_widget cs_gray_bg cs_radius_10">
              <div class="cs_sidebar_tags">
                <h3 class="cs_sidebar_widget_title cs_fs_22 cs_semibold cs_mb_22">Tags</h3>
                <div class="cs_tags_links cs_fs_14 cs_heading_color cs_heading_font">
                  <?php foreach ($tags as $tag): ?>
                    <a href="blog.html" class="cs_tag_link cs_white_bg cs_radius_4"><span><?= h($tag) ?></span></a>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        </aside>

        <div class="col-xl-8 col-lg-7">
          <article class="cs_post_details">
            <div class="cs_post_banner cs_radius_10 cs_mb_40 position-relative">
              <img src="<?= h((string)$post['image_url']) ?>" alt="<?= h((string)$post['title']) ?>">
              <div class="cs_posted_by cs_center_column cs_heading_font cs_radius_8 position-absolute">
                <span class="cs_fs_24 cs_bold cs_white_color"><?= h($day) ?></span>
                <span class="cs_fs_12 cs_white_color"><?= h($month) ?></span>
              </div>
            </div>
            <div class="cs_post_meta_wrapper cs_mb_17">
              <div class="cs_post_meta">
                <span class="cs_blue_color"><i class="fa-regular fa-user"></i></span>
                <span class="cs_heading_color"><?= h((string)$post['author_name']) ?></span>
              </div>
              <div class="cs_post_meta">
                <span class="cs_blue_color"><i class="fa-solid fa-calendar-days"></i></span>
                <span class="cs_heading_color"><?= h($fullDate) ?></span>
              </div>
              <div class="cs_post_meta">
                <span class="cs_blue_color"><i class="fa-solid fa-tag"></i></span>
                <span class="cs_heading_color"><?= h((string)$post['category']) ?></span>
              </div>
            </div>
            <h2><?= h((string)$post['title']) ?></h2>
            <?php if (!empty($post['excerpt'])): ?><p><strong><?= h((string)$post['excerpt']) ?></strong></p><?php endif; ?>
            <div class="adg-post-content"><?= (string)$post['content_html'] ?></div>
            <div class="cs_post_share_wrapper">
              <div class="cs_post_tags cs_style_1">
                <h3 class="cs_fs_16 cs_semibold">Tags:</h3>
                <div class="cs_tags_links cs_fs_14 cs_heading_color cs_heading_font">
                  <a href="blog.html" class="cs_tag_link cs_white_bg"><span><?= h((string)$post['category']) ?></span></a>
                </div>
              </div>
              <div class="cs_post_socials">
                <h3 class="cs_fs_16 cs_semibold">Share:</h3>
                <div class="cs_social_links cs_style_2">
                  <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                  <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                  <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
              </div>
            </div>
          </article>
        </div>
      </div>
    </div>
    <div class="cs_height_120 cs_height_lg_80"></div>
  </section>

  <div id="adgnext-footer"></div>
  <button type="button" aria-label="Scroll to top button" class="cs_scrollup cs_purple_bg cs_white_color cs_radius_100">
    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 10L1.7625 11.7625L8.75 4.7875V20H11.25V4.7875L18.225 11.775L20 10L10 0L0 10Z" fill="currentColor" /></svg>
  </button>

  <script src="assets/js/components.js?v=20260306-4"></script>
  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/wow.min.js"></script>
  <script src="assets/js/jquery.slick.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
