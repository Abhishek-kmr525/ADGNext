USE adgnext_auth;

INSERT INTO users (full_name, email, phone, company, password_hash, role)
VALUES ('Super Admin', 'superadmin@adgnext.local', '', 'ADGNext', '$2y$12$2VOTGm4c336ZZ0CUjyhL..d4tWIypsBpiDvC4vU2yYLUHM2m1uC5G', 'super_admin')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), role = 'super_admin';

INSERT INTO users (full_name, email, phone, company, password_hash, role)
VALUES ('Admin User', 'admin@adgnext.local', '', 'ADGNext', '$2y$12$2ahpcl7K0FBBNEH1o36zk.FnzsgwEd3rY1uXRyE.iBxuVJPfIo8he', 'admin')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), role = 'admin';
