USE adgnext_auth;

CREATE TABLE IF NOT EXISTS blog_settings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  page_heading_title VARCHAR(180) NOT NULL DEFAULT 'Our Blog',
  page_heading_subtitle VARCHAR(255) NULL,
  section_title VARCHAR(180) NOT NULL DEFAULT 'Insights for the Modern Enterprise',
  section_description TEXT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS blog_categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_blog_categories_name (name),
  UNIQUE KEY uq_blog_categories_slug (slug)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS blog_posts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(220) NOT NULL,
  slug VARCHAR(220) NOT NULL,
  category_id INT UNSIGNED NULL,
  category VARCHAR(120) NOT NULL DEFAULT 'Technology',
  author_name VARCHAR(120) NOT NULL DEFAULT 'ADGNext Team',
  published_on DATE NOT NULL,
  image_url VARCHAR(255) NOT NULL,
  excerpt TEXT NULL,
  content_html MEDIUMTEXT NULL,
  post_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_blog_slug (slug)
) ENGINE=InnoDB;

ALTER TABLE blog_posts
  ADD COLUMN IF NOT EXISTS category_id INT UNSIGNED NULL AFTER slug;

INSERT INTO blog_settings (id, page_heading_title, page_heading_subtitle, section_title, section_description)
SELECT 1, 'Our Blog', 'Home / Blog', 'Insights for the Modern Enterprise',
       'ERP best practices, industry trends, product updates, and expert perspectives.'
WHERE NOT EXISTS (SELECT 1 FROM blog_settings WHERE id = 1);

INSERT INTO blog_categories (name, slug, sort_order, is_active)
SELECT * FROM (
  SELECT 'Development' AS name, 'development' AS slug, 1 AS sort_order, 1 AS is_active
  UNION ALL SELECT 'Technology', 'technology', 2, 1
  UNION ALL SELECT 'Marketing', 'marketing', 3, 1
) seed
WHERE NOT EXISTS (SELECT 1 FROM blog_categories LIMIT 1);

INSERT INTO blog_posts (title, slug, category_id, category, author_name, published_on, image_url, excerpt, content_html, post_order, is_active)
SELECT * FROM (
  SELECT 'How to Comprehensive at SaaS Developments.' AS title,
         'how-to-comprehensive-at-saas-developments' AS slug,
         (SELECT id FROM blog_categories WHERE slug='development' LIMIT 1) AS category_id,
         'Development' AS category,
         'Adam Smith' AS author_name,
         DATE('2025-01-11') AS published_on,
         'assets/img/post-img-7.jpg' AS image_url,
         'Learn the implementation patterns, module prioritization, and process governance needed for successful SaaS ERP development.' AS excerpt,
         '<p>Strong ERP programs begin by fixing process bottlenecks before software rollout. Define ownership, map approvals, and align KPIs.</p><p>ADGNext helps teams deploy in phases, monitor adoption, and continuously optimize data quality and workflows.</p>' AS content_html,
         1 AS post_order,
         1 AS is_active
  UNION ALL
  SELECT '6 Essential Tips for Big Commerce Stores',
         '6-essential-tips-for-big-commerce-stores',
         (SELECT id FROM blog_categories WHERE slug='technology' LIMIT 1),
         'Technology',
         'Adam Smith',
         DATE('2025-01-11'),
         'assets/img/post-img-8.jpg',
         'From inventory planning to unified finance, these tips improve speed and control for fast-growing commerce businesses.',
         '<p>Commerce operations need synchronized procurement, warehouse visibility, and accurate demand planning.</p><p>Use unified dashboards and exception alerts to improve order cycle time and fulfillment quality.</p>',
         2,
         1
  UNION ALL
  SELECT 'Empowering Startups & Small Businesses',
         'empowering-startups-and-small-businesses',
         (SELECT id FROM blog_categories WHERE slug='marketing' LIMIT 1),
         'Marketing',
         'Adam Smith',
         DATE('2025-01-11'),
         'assets/img/post-img-9.jpg',
         'Small teams can still run enterprise-grade operations with modular ERP, automation, and decision-ready reporting.',
         '<p>Startups can avoid tool sprawl by using one core platform for finance, HR, and operations.</p><p>Choose modules in stages and keep the data model clean from day one.</p>',
         3,
         1
) seed
WHERE NOT EXISTS (SELECT 1 FROM blog_posts LIMIT 1);

UPDATE blog_posts p
JOIN blog_categories c ON c.name = p.category
SET p.category_id = c.id
WHERE p.category_id IS NULL;
