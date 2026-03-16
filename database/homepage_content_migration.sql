CREATE TABLE IF NOT EXISTS homepage_stats_settings (
  id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  section_title VARCHAR(180) NOT NULL DEFAULT 'Why Businesses Choose ADGNext',
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS homepage_stats (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  label VARCHAR(180) NOT NULL,
  stat_value VARCHAR(40) NOT NULL,
  suffix VARCHAR(20) NOT NULL DEFAULT '+',
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS testimonial_settings (
  id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  section_subtitle VARCHAR(180) NOT NULL DEFAULT 'Testimonial',
  section_title VARCHAR(255) NOT NULL DEFAULT 'Positive Feedback from Our Clients',
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS testimonials (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  person_name VARCHAR(180) NOT NULL,
  role_title VARCHAR(180) NOT NULL,
  company_name VARCHAR(180) NOT NULL DEFAULT '',
  quote_text TEXT NOT NULL,
  rating TINYINT UNSIGNED NOT NULL DEFAULT 5,
  image_url VARCHAR(255) NOT NULL DEFAULT '',
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS faq_settings (
  id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  section_subtitle VARCHAR(180) NOT NULL DEFAULT 'FAQ’s',
  section_title VARCHAR(255) NOT NULL DEFAULT 'Frequently Ask Questions',
  section_description TEXT NULL,
  button_label VARCHAR(120) NOT NULL DEFAULT 'Check More Faq',
  button_href VARCHAR(255) NOT NULL DEFAULT 'contact.html',
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS faqs (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  question VARCHAR(255) NOT NULL,
  answer TEXT NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO homepage_stats_settings (id, section_title)
VALUES (1, 'Why Businesses Choose ADGNext')
ON DUPLICATE KEY UPDATE section_title = VALUES(section_title);

INSERT INTO testimonial_settings (id, section_subtitle, section_title)
VALUES (1, 'Testimonial', 'Positive Feedback from Our Clients')
ON DUPLICATE KEY UPDATE section_subtitle = VALUES(section_subtitle), section_title = VALUES(section_title);

INSERT INTO faq_settings (id, section_subtitle, section_title, section_description, button_label, button_href)
VALUES (1, 'FAQ’s', 'Frequently Ask Questions', 'Get answers to common questions about implementation, customization, security, and support.', 'Check More Faq', 'contact.html')
ON DUPLICATE KEY UPDATE section_subtitle = VALUES(section_subtitle), section_title = VALUES(section_title), section_description = VALUES(section_description), button_label = VALUES(button_label), button_href = VALUES(button_href);

INSERT INTO homepage_stats (label, stat_value, suffix, sort_order, is_active)
SELECT 'Businesses Served', '200', '+', 1, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM homepage_stats LIMIT 1);
INSERT INTO homepage_stats (label, stat_value, suffix, sort_order, is_active)
SELECT 'Industries Supported', '15', '+', 2, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM homepage_stats WHERE sort_order = 2);
INSERT INTO homepage_stats (label, stat_value, suffix, sort_order, is_active)
SELECT 'Avg. Reduction in Operational Costs', '40', '%', 3, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM homepage_stats WHERE sort_order = 3);
INSERT INTO homepage_stats (label, stat_value, suffix, sort_order, is_active)
SELECT 'Uptime SLA', '99.9', '%', 4, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM homepage_stats WHERE sort_order = 4);

INSERT INTO testimonials (person_name, role_title, company_name, quote_text, rating, image_url, sort_order, is_active)
SELECT 'Operations Director', 'Operations Director', 'Mid Size Manufacturing Company', 'ADGNext transformed how we manage our supply chain. We reduced procurement cycle times by 35% within the first three months.', 5, 'assets/img/human-2.png', 1, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM testimonials LIMIT 1);
INSERT INTO testimonials (person_name, role_title, company_name, quote_text, rating, image_url, sort_order, is_active)
SELECT 'Chief Financial Officer', 'CFO', 'Regional Services Firm', 'The finance module is incredibly powerful. Month end close used to take us 10 days. Now it is done in 2.', 5, 'assets/img/human-2.png', 2, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM testimonials WHERE sort_order = 2);
INSERT INTO testimonials (person_name, role_title, company_name, quote_text, rating, image_url, sort_order, is_active)
SELECT 'HR Transformation Lead', 'HR Transformation Lead', 'Growing Multi Entity Business', 'Payroll, attendance, and leave approvals are finally in one place. Our HR team saves hours every week.', 5, 'assets/img/human-2.png', 3, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM testimonials WHERE sort_order = 3);

INSERT INTO faqs (question, answer, sort_order, is_active)
SELECT 'Q. How long does ADGNext implementation usually take?', 'Implementation timelines depend on modules, integrations, and data readiness. Most mid market rollouts start delivering value within a phased go live approach rather than a single big bang launch.', 1, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM faqs LIMIT 1);
INSERT INTO faqs (question, answer, sort_order, is_active)
SELECT 'Q. Can ADGNext be customized for our workflows?', 'Yes. ADGNext supports configurable workflows, approval chains, forms, reports, and role based experiences so teams can align the system with real operations.', 2, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM faqs WHERE sort_order = 2);
INSERT INTO faqs (question, answer, sort_order, is_active)
SELECT 'Q. Is the platform secure for enterprise use?', 'ADGNext includes encryption, access control, audit trails, and administrative governance features designed for enterprise security and compliance requirements.', 3, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM faqs WHERE sort_order = 3);
INSERT INTO faqs (question, answer, sort_order, is_active)
SELECT 'Q. Do you provide ongoing support after deployment?', 'Yes. Teams can continue with managed support, optimization, training, and enhancement planning after go live.', 4, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM faqs WHERE sort_order = 4);
