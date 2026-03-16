USE adgnext_auth;

ALTER TABLE products
  ADD COLUMN IF NOT EXISTS icon_url VARCHAR(255) NULL AFTER image_url;
