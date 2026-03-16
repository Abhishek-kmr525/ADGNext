USE adgnext_auth;

CREATE TABLE IF NOT EXISTS product_categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_product_cat_name (name),
  UNIQUE KEY uq_product_cat_slug (slug)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(180) NOT NULL,
  slug VARCHAR(220) NOT NULL,
  category_id INT UNSIGNED NULL,
  short_description TEXT NULL,
  content_html MEDIUMTEXT NULL,
  image_url VARCHAR(255) NULL,
  cta_url VARCHAR(255) NOT NULL DEFAULT 'contact.html',
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_products_slug (slug)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS industry_categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_industry_cat_name (name),
  UNIQUE KEY uq_industry_cat_slug (slug)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS industries (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(180) NOT NULL,
  slug VARCHAR(220) NOT NULL,
  category_id INT UNSIGNED NULL,
  short_description TEXT NULL,
  content_html MEDIUMTEXT NULL,
  image_url VARCHAR(255) NULL,
  cta_url VARCHAR(255) NOT NULL DEFAULT 'contact.html',
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_industries_slug (slug)
) ENGINE=InnoDB;

INSERT INTO product_categories (name, slug, sort_order, is_active)
SELECT * FROM (
  SELECT 'ERP' AS name, 'erp' AS slug, 1 AS sort_order, 1 AS is_active
  UNION ALL SELECT 'Payroll', 'payroll', 2, 1
  UNION ALL SELECT 'Logistics', 'logistics', 3, 1
) seed
WHERE NOT EXISTS (SELECT 1 FROM product_categories LIMIT 1);

INSERT INTO industry_categories (name, slug, sort_order, is_active)
SELECT * FROM (
  SELECT 'Manufacturing' AS name, 'manufacturing' AS slug, 1 AS sort_order, 1 AS is_active
  UNION ALL SELECT 'Retail', 'retail', 2, 1
  UNION ALL SELECT 'Services', 'services', 3, 1
) seed
WHERE NOT EXISTS (SELECT 1 FROM industry_categories LIMIT 1);
