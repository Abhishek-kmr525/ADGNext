USE adgnext_auth;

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

ALTER TABLE blog_posts
  ADD COLUMN IF NOT EXISTS category_id INT UNSIGNED NULL AFTER slug;

INSERT INTO blog_categories (name, slug, sort_order, is_active)
SELECT DISTINCT category AS name,
       LOWER(REPLACE(REPLACE(TRIM(category), ' ', '-'), '&', 'and')) AS slug,
       0,
       1
FROM blog_posts
WHERE category IS NOT NULL AND TRIM(category) <> ''
  AND NOT EXISTS (
    SELECT 1 FROM blog_categories bc WHERE bc.name = blog_posts.category
  );

UPDATE blog_posts p
JOIN blog_categories c ON c.name = p.category
SET p.category_id = c.id
WHERE p.category_id IS NULL;
