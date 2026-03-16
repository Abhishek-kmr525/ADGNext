USE adgnext_auth;

ALTER TABLE users
  ADD COLUMN role ENUM('customer','admin','super_admin') NOT NULL DEFAULT 'customer' AFTER password_hash;

CREATE TABLE IF NOT EXISTS menu_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  label VARCHAR(120) NOT NULL,
  href VARCHAR(255) NOT NULL,
  menu_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO menu_items (label, href, menu_order, is_active)
SELECT 'Products', 'product.html', 1, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM menu_items LIMIT 1);
INSERT INTO menu_items (label, href, menu_order, is_active)
SELECT 'Industries', 'industries.html', 2, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE menu_order = 2);
INSERT INTO menu_items (label, href, menu_order, is_active)
SELECT 'Why ADGNext', 'why-adgnext.html', 3, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE menu_order = 3);
INSERT INTO menu_items (label, href, menu_order, is_active)
SELECT 'Pricing', 'pricing.html', 4, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE menu_order = 4);
INSERT INTO menu_items (label, href, menu_order, is_active)
SELECT 'Blog', 'blog.html', 5, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE menu_order = 5);
INSERT INTO menu_items (label, href, menu_order, is_active)
SELECT 'About Us', 'about.html', 6, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE menu_order = 6);
INSERT INTO menu_items (label, href, menu_order, is_active)
SELECT 'Contact', 'contact.html', 7, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE menu_order = 7);
