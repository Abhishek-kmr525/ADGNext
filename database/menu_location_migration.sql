USE adgnext_auth;

ALTER TABLE menu_items
  ADD COLUMN IF NOT EXISTS location ENUM('header','footer') NOT NULL DEFAULT 'header' AFTER href,
  ADD COLUMN IF NOT EXISTS section_key ENUM('products','company','support') DEFAULT NULL AFTER location;

UPDATE menu_items
SET location = 'header', section_key = NULL
WHERE location IS NULL OR location = '';

INSERT INTO menu_items (label, href, location, section_key, menu_order, is_active)
SELECT 'Finance & Accounting', 'module-finance.html', 'footer', 'products', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE location='footer' AND section_key='products' AND label='Finance & Accounting');
INSERT INTO menu_items (label, href, location, section_key, menu_order, is_active)
SELECT 'HR & Payroll', 'module-hr-payroll.html', 'footer', 'products', 2, 1
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE location='footer' AND section_key='products' AND label='HR & Payroll');
INSERT INTO menu_items (label, href, location, section_key, menu_order, is_active)
SELECT 'Supply Chain', 'module-supply-chain.html', 'footer', 'products', 3, 1
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE location='footer' AND section_key='products' AND label='Supply Chain');
INSERT INTO menu_items (label, href, location, section_key, menu_order, is_active)
SELECT 'Manufacturing', 'module-manufacturing.html', 'footer', 'products', 4, 1
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE location='footer' AND section_key='products' AND label='Manufacturing');
INSERT INTO menu_items (label, href, location, section_key, menu_order, is_active)
SELECT 'CRM & Sales', 'module-crm.html', 'footer', 'products', 5, 1
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE location='footer' AND section_key='products' AND label='CRM & Sales');
INSERT INTO menu_items (label, href, location, section_key, menu_order, is_active)
SELECT 'Business Intelligence', 'module-bi.html', 'footer', 'products', 6, 1
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE location='footer' AND section_key='products' AND label='Business Intelligence');
INSERT INTO menu_items (label, href, location, section_key, menu_order, is_active)
SELECT 'Asset Management', 'module-assets.html', 'footer', 'products', 7, 1
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE location='footer' AND section_key='products' AND label='Asset Management');
INSERT INTO menu_items (label, href, location, section_key, menu_order, is_active)
SELECT 'Project Management', 'module-projects.html', 'footer', 'products', 8, 1
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE location='footer' AND section_key='products' AND label='Project Management');

INSERT INTO menu_items (label, href, location, section_key, menu_order, is_active)
SELECT 'About Us', 'about.html', 'footer', 'company', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE location='footer' AND section_key='company' AND label='About Us');
INSERT INTO menu_items (label, href, location, section_key, menu_order, is_active)
SELECT 'Blog', 'blog.html', 'footer', 'company', 2, 1
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE location='footer' AND section_key='company' AND label='Blog');
INSERT INTO menu_items (label, href, location, section_key, menu_order, is_active)
SELECT 'Contact', 'contact.html', 'footer', 'company', 3, 1
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE location='footer' AND section_key='company' AND label='Contact');

INSERT INTO menu_items (label, href, location, section_key, menu_order, is_active)
SELECT 'Resources', 'resources.html', 'footer', 'support', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE location='footer' AND section_key='support' AND label='Resources');
INSERT INTO menu_items (label, href, location, section_key, menu_order, is_active)
SELECT 'Privacy Policy', 'privacy-policy.html', 'footer', 'support', 2, 1
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE location='footer' AND section_key='support' AND label='Privacy Policy');
INSERT INTO menu_items (label, href, location, section_key, menu_order, is_active)
SELECT 'Terms of Service', 'terms-of-service.html', 'footer', 'support', 3, 1
WHERE NOT EXISTS (SELECT 1 FROM menu_items WHERE location='footer' AND section_key='support' AND label='Terms of Service');
