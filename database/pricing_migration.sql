USE adgnext_auth;

CREATE TABLE IF NOT EXISTS pricing_settings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  section_title VARCHAR(180) NOT NULL DEFAULT 'Starter Plan For Everyone',
  section_description TEXT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pricing_plans (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  price_label VARCHAR(80) NOT NULL DEFAULT 'Custom',
  price_suffix VARCHAR(120) NOT NULL DEFAULT 'Per User/Month',
  short_description TEXT NULL,
  icon_class VARCHAR(80) NOT NULL DEFAULT 'fa-regular fa-gem',
  button_label VARCHAR(80) NOT NULL DEFAULT 'Get Started',
  button_href VARCHAR(255) NOT NULL DEFAULT 'contact.html',
  card_style ENUM('mint','light') NOT NULL DEFAULT 'mint',
  is_popular TINYINT(1) NOT NULL DEFAULT 0,
  plan_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pricing_plan_features (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  plan_id INT UNSIGNED NOT NULL,
  feature_text VARCHAR(255) NOT NULL,
  is_included TINYINT(1) NOT NULL DEFAULT 1,
  feature_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_pricing_feature_plan FOREIGN KEY (plan_id) REFERENCES pricing_plans(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO pricing_settings (section_title, section_description)
SELECT
  'Starter Plan For Everyone',
  'All the generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet.'
WHERE NOT EXISTS (SELECT 1 FROM pricing_settings LIMIT 1);

INSERT INTO pricing_plans (name, price_label, price_suffix, short_description, icon_class, button_label, button_href, card_style, is_popular, plan_order, is_active)
SELECT * FROM (
  SELECT 'Basic Plan' AS name, '$0' AS price_label, 'Per User/Month' AS price_suffix,
         'Get essential features to kickstart your journey to success' AS short_description,
         'fa-regular fa-money-bill-1' AS icon_class, 'Get Started' AS button_label,
         'contact.html' AS button_href, 'mint' AS card_style, 0 AS is_popular, 1 AS plan_order, 1 AS is_active
  UNION ALL
  SELECT 'Standard Plan', '$39', 'Per User/Month',
         'Get essential features to kickstart your journey to success',
         'fa-regular fa-gem', 'Get Started',
         'contact.html', 'mint', 1, 2, 1
  UNION ALL
  SELECT 'Business Plan', '$49', 'Per User/Month',
         'Get essential features to kickstart your journey to success',
         'fa-regular fa-crown', 'Get Started',
         'contact.html', 'light', 0, 3, 1
) seed
WHERE NOT EXISTS (SELECT 1 FROM pricing_plans LIMIT 1);

INSERT INTO pricing_plan_features (plan_id, feature_text, is_included, feature_order)
SELECT p.id, f.feature_text, f.is_included, f.feature_order
FROM pricing_plans p
JOIN (
  SELECT 'Basic Plan' AS plan_name, 'Access to all basic features' AS feature_text, 1 AS is_included, 1 AS feature_order
  UNION ALL SELECT 'Basic Plan', 'Basic reporting and analytics', 1, 2
  UNION ALL SELECT 'Basic Plan', 'Up to 10 individual users', 1, 3
  UNION ALL SELECT 'Basic Plan', 'Weekly meeting for teams', 0, 4
  UNION ALL SELECT 'Basic Plan', 'Task management', 0, 5
  UNION ALL SELECT 'Basic Plan', 'Team management', 0, 6
  UNION ALL SELECT 'Basic Plan', 'Chat support', 0, 7

  UNION ALL SELECT 'Standard Plan', 'Access to all basic features', 1, 1
  UNION ALL SELECT 'Standard Plan', 'Basic reporting and analytics', 1, 2
  UNION ALL SELECT 'Standard Plan', 'Up to 10 individual users', 1, 3
  UNION ALL SELECT 'Standard Plan', 'Weekly meeting for teams', 1, 4
  UNION ALL SELECT 'Standard Plan', 'Task management', 1, 5
  UNION ALL SELECT 'Standard Plan', 'Team management', 0, 6
  UNION ALL SELECT 'Standard Plan', 'Chat support', 0, 7

  UNION ALL SELECT 'Business Plan', 'Access to all basic features', 1, 1
  UNION ALL SELECT 'Business Plan', 'Basic reporting and analytics', 1, 2
  UNION ALL SELECT 'Business Plan', 'Up to 10 individual users', 1, 3
  UNION ALL SELECT 'Business Plan', 'Weekly meeting for teams', 1, 4
  UNION ALL SELECT 'Business Plan', 'Task management', 1, 5
  UNION ALL SELECT 'Business Plan', 'Team management', 1, 6
  UNION ALL SELECT 'Business Plan', 'Chat support', 1, 7
) f ON f.plan_name = p.name
WHERE NOT EXISTS (SELECT 1 FROM pricing_plan_features LIMIT 1);
