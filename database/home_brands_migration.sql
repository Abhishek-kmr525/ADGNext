USE adgnext_auth;

CREATE TABLE IF NOT EXISTS home_brand_settings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  section_text VARCHAR(255) NOT NULL DEFAULT 'Trusted by 200+ companies across 15+ industries',
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS home_brands (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(140) NOT NULL,
  image_url VARCHAR(255) NOT NULL,
  target_url VARCHAR(255) NOT NULL DEFAULT '#',
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO home_brand_settings (id, section_text)
SELECT 1, 'Trusted by 200+ companies across 15+ industries'
WHERE NOT EXISTS (SELECT 1 FROM home_brand_settings WHERE id = 1);

INSERT INTO home_brands (name, image_url, target_url, sort_order, is_active)
SELECT * FROM (
  SELECT 'Brand 11' AS name, 'assets/img/brand-11.svg' AS image_url, '#' AS target_url, 1 AS sort_order, 1 AS is_active
  UNION ALL SELECT 'Brand 12', 'assets/img/brand-12.svg', '#', 2, 1
  UNION ALL SELECT 'Brand 13', 'assets/img/brand-13.svg', '#', 3, 1
  UNION ALL SELECT 'Brand 14', 'assets/img/brand-14.svg', '#', 4, 1
  UNION ALL SELECT 'Brand 15', 'assets/img/brand-15.svg', '#', 5, 1
  UNION ALL SELECT 'Brand 13 Secondary', 'assets/img/brand-13.svg', '#', 6, 1
) seed
WHERE NOT EXISTS (SELECT 1 FROM home_brands LIMIT 1);
