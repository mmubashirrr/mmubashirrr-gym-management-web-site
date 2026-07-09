-- =====================================================================
-- GymPro — Gym Management System
-- Database schema
--
-- Matches the actual application code (login.php, admin/*, member/*):
-- three tables only — users, members, payments. The landing page
-- mentions attendance tracking and an equipment inventory, but no
-- code for those exists yet, so they're intentionally left out here.
--
-- Usage:
--   mysql -u root -p < gym.sql
-- =====================================================================

CREATE DATABASE IF NOT EXISTS gym_db;
USE gym_db;

-- ---------------------------------------------------------------------
-- Table: users
-- Every login (admin or member) is a row here. login.php checks
-- password with password_verify() against the `password` hash.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('admin', 'member') NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------------------
-- Table: members
-- One row per member, 1:1 with a `users` row (role = 'member').
-- Deleting the user cascades and removes their member profile.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS members (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    user_id            INT NOT NULL,
    phone              VARCHAR(20),
    address            TEXT,
    joining_date       DATE,
    membership_type    VARCHAR(50),   -- Basic / Pro / Elite, set by the admin/member UI
    membership_expiry  DATE,
    status             ENUM('active', 'inactive') DEFAULT 'active',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ---------------------------------------------------------------------
-- Table: payments
-- Deleting a member cascades and removes their payment history.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS payments (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    member_id       INT NOT NULL,
    amount          DECIMAL(10,2) NOT NULL,
    payment_date    DATE NOT NULL,
    payment_method  VARCHAR(50),
    remarks         TEXT,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
);

-- =====================================================================
-- Sample data
-- =====================================================================

-- Default admin login — email: admin@gym.com, password: admin123
-- (this hash is already valid for 'admin123'; update_pass.php can
-- reset it again later if you ever change it)
INSERT INTO users (name, email, password, role)
VALUES ('System Admin', 'admin@gym.com', '$2y$10$bqFxJFaPeXGywwwJnX9W4OyDl6JIJS1VUW8axlhd6w5VTZ2wMHfOq', 'admin');

-- A couple of sample members so admin/members.php and the dashboards
-- aren't empty on first run. Password for both is also 'admin123'.
INSERT INTO users (name, email, password, role) VALUES
('Ali Raza',   'ali.raza@example.com',   '$2y$10$bqFxJFaPeXGywwwJnX9W4OyDl6JIJS1VUW8axlhd6w5VTZ2wMHfOq', 'member'),
('Sana Malik', 'sana.malik@example.com', '$2y$10$bqFxJFaPeXGywwwJnX9W4OyDl6JIJS1VUW8axlhd6w5VTZ2wMHfOq', 'member');

INSERT INTO members (user_id, phone, address, joining_date, membership_type, membership_expiry, status) VALUES
(2, '555-0301', '12 Garden Town, Lahore', CURDATE() - INTERVAL 60 DAY, 'Pro',   CURDATE() + INTERVAL 10 DAY, 'active'),
(3, '555-0302', '45 Model Town, Lahore',  CURDATE() - INTERVAL 20 DAY, 'Basic', CURDATE() + INTERVAL 40 DAY, 'active');

INSERT INTO payments (member_id, amount, payment_date, payment_method, remarks) VALUES
(1, 5000.00, CURDATE() - INTERVAL 60 DAY, 'Card', 'Pro plan — first month'),
(2, 3000.00, CURDATE() - INTERVAL 20 DAY, 'Cash', 'Basic plan — first month');
