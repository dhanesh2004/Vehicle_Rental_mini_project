-- Vehicle Rental Management System
-- MySQL Database Schema
-- Compatible with MySQL 5.7+ / MariaDB 10.3+

CREATE DATABASE IF NOT EXISTS vehicle_rental
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE vehicle_rental;

-- ============================================================
-- USERS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name       VARCHAR(100)    NOT NULL,
    email           VARCHAR(150)    NOT NULL UNIQUE,
    phone           VARCHAR(20)     NOT NULL,
    password        VARCHAR(255)    NOT NULL,
    profile_image   VARCHAR(255)    DEFAULT NULL,
    role            ENUM('user','admin') DEFAULT 'user',
    status          ENUM('active','inactive','blocked') DEFAULT 'active',
    created_at      TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP       DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_email (email),
    INDEX idx_users_status (status)
) ENGINE=InnoDB;

-- ============================================================
-- GOOGLE USERS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS google_users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED    NOT NULL,
    google_id   VARCHAR(100)    NOT NULL UNIQUE,
    email       VARCHAR(150)    NOT NULL,
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_google_id (google_id)
) ENGINE=InnoDB;

-- ============================================================
-- ADMINS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS admins (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)     NOT NULL UNIQUE,
    email       VARCHAR(150)    NOT NULL UNIQUE,
    password    VARCHAR(255)    NOT NULL,
    full_name   VARCHAR(100)    NOT NULL,
    last_login  TIMESTAMP       NULL DEFAULT NULL,
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_admins_username (username)
) ENGINE=InnoDB;

-- ============================================================
-- VEHICLES TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS vehicles (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    vehicle_name        VARCHAR(100)    NOT NULL,
    brand               VARCHAR(50)     NOT NULL,
    model               VARCHAR(50)     NOT NULL,
    category            ENUM('Bike','Scooter','Hatchback','Sedan','SUV','Luxury Car') NOT NULL,
    fuel_type           ENUM('Petrol','Diesel','Electric','Hybrid','CNG') NOT NULL,
    transmission        ENUM('Manual','Automatic') NOT NULL,
    seating_capacity    TINYINT UNSIGNED NOT NULL DEFAULT 2,
    registration_number VARCHAR(20)     NOT NULL UNIQUE,
    rental_price_per_day DECIMAL(10,2)  NOT NULL,
    description         TEXT,
    availability_status ENUM('available','rented','maintenance','unavailable') DEFAULT 'available',
    main_image          VARCHAR(255)    DEFAULT NULL,
    created_at          TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP       DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_vehicles_category (category),
    INDEX idx_vehicles_brand (brand),
    INDEX idx_vehicles_fuel (fuel_type),
    INDEX idx_vehicles_transmission (transmission),
    INDEX idx_vehicles_availability (availability_status),
    INDEX idx_vehicles_price (rental_price_per_day)
) ENGINE=InnoDB;

-- ============================================================
-- VEHICLE IMAGES TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS vehicle_images (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    vehicle_id  INT UNSIGNED    NOT NULL,
    image_path  VARCHAR(255)    NOT NULL,
    is_main     TINYINT(1)      DEFAULT 0,
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE,
    INDEX idx_vehicle_images_vehicle (vehicle_id)
) ENGINE=InnoDB;

-- ============================================================
-- BOOKINGS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS bookings (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_number  VARCHAR(20)     NOT NULL UNIQUE,
    user_id         INT UNSIGNED    NOT NULL,
    vehicle_id      INT UNSIGNED    NOT NULL,
    pickup_date     DATE            NOT NULL,
    return_date     DATE            NOT NULL,
    total_days      INT UNSIGNED    NOT NULL,
    rental_cost     DECIMAL(10,2)   NOT NULL,
    tax_amount      DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    total_cost      DECIMAL(10,2)   NOT NULL,
    status          ENUM('pending','approved','active','completed','cancelled') DEFAULT 'pending',
    notes           TEXT,
    created_at      TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP       DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id),
    INDEX idx_bookings_user (user_id),
    INDEX idx_bookings_vehicle (vehicle_id),
    INDEX idx_bookings_status (status),
    INDEX idx_bookings_dates (pickup_date, return_date),
    INDEX idx_bookings_number (booking_number)
) ENGINE=InnoDB;

-- ============================================================
-- PAYMENTS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS payments (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id      INT UNSIGNED    NOT NULL,
    payment_method  VARCHAR(50)     DEFAULT 'offline',
    amount          DECIMAL(10,2)   NOT NULL,
    payment_status  ENUM('pending','completed','failed','refunded') DEFAULT 'pending',
    transaction_id  VARCHAR(100)    DEFAULT NULL,
    paid_at         TIMESTAMP       NULL DEFAULT NULL,
    created_at      TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    INDEX idx_payments_booking (booking_id),
    INDEX idx_payments_status (payment_status)
) ENGINE=InnoDB;

-- ============================================================
-- REVIEWS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS reviews (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED    NOT NULL,
    vehicle_id  INT UNSIGNED    NOT NULL,
    booking_id  INT UNSIGNED    DEFAULT NULL,
    rating      TINYINT UNSIGNED NOT NULL,
    review_text TEXT,
    status      ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id),
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE SET NULL,
    UNIQUE KEY unique_user_vehicle (user_id, vehicle_id),
    INDEX idx_reviews_vehicle (vehicle_id),
    INDEX idx_reviews_status (status),
    CONSTRAINT chk_rating CHECK (rating BETWEEN 1 AND 5)
) ENGINE=InnoDB;

-- ============================================================
-- NOTIFICATIONS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS notifications (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED    DEFAULT NULL,
    admin_id    INT UNSIGNED    DEFAULT NULL,
    type        VARCHAR(50)     NOT NULL,
    title       VARCHAR(200)    NOT NULL,
    message     TEXT            NOT NULL,
    is_read     TINYINT(1)      DEFAULT 0,
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_notifications_user (user_id),
    INDEX idx_notifications_read (is_read)
) ENGINE=InnoDB;

-- ============================================================
-- CONTACT MESSAGES TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS contact_messages (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED    DEFAULT NULL,
    name        VARCHAR(100)    NOT NULL,
    email       VARCHAR(150)    NOT NULL,
    subject     VARCHAR(200)    NOT NULL,
    message     TEXT            NOT NULL,
    status      ENUM('new','read','replied') DEFAULT 'new',
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_contact_status (status)
) ENGINE=InnoDB;

-- ============================================================
-- PASSWORD RESETS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS password_resets (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email       VARCHAR(150)    NOT NULL,
    token       VARCHAR(255)    NOT NULL,
    expires_at  TIMESTAMP       NOT NULL,
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_reset_token (token),
    INDEX idx_reset_email (email)
) ENGINE=InnoDB;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Default Admin (password: Admin@123)
INSERT INTO admins (username, email, password, full_name) VALUES
('admin', 'admin@vehiclerental.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator');

-- Sample Vehicles
INSERT INTO vehicles (vehicle_name, brand, model, category, fuel_type, transmission, seating_capacity, registration_number, rental_price_per_day, description, availability_status) VALUES
('Royal Enfield Classic', 'Royal Enfield', 'Classic 350', 'Bike', 'Petrol', 'Manual', 2, 'MH12AB1234', 800.00, 'Iconic cruiser bike perfect for long rides and city exploration.', 'available'),
('Honda Activa 6G', 'Honda', 'Activa 6G', 'Scooter', 'Petrol', 'Automatic', 2, 'MH12CD5678', 400.00, 'Reliable and fuel-efficient scooter for daily commuting.', 'available'),
('Maruti Swift', 'Maruti Suzuki', 'Swift VXI', 'Hatchback', 'Petrol', 'Manual', 5, 'MH12EF9012', 1200.00, 'Compact hatchback with excellent mileage and easy handling.', 'available'),
('Honda City', 'Honda', 'City ZX CVT', 'Sedan', 'Petrol', 'Automatic', 5, 'MH12GH3456', 1800.00, 'Premium sedan with spacious interiors and smooth ride.', 'available'),
('Hyundai Creta', 'Hyundai', 'Creta SX', 'SUV', 'Diesel', 'Automatic', 5, 'MH12IJ7890', 2500.00, 'Feature-rich SUV ideal for family trips and adventures.', 'available'),
('Mercedes-Benz E-Class', 'Mercedes-Benz', 'E 200', 'Luxury Car', 'Petrol', 'Automatic', 5, 'MH12KL1234', 8000.00, 'Luxury sedan with premium comfort and advanced features.', 'available'),
('TVS Apache RTR', 'TVS', 'Apache RTR 160', 'Bike', 'Petrol', 'Manual', 2, 'MH12MN5678', 600.00, 'Sporty bike with aggressive styling and great performance.', 'available'),
('Toyota Innova Crysta', 'Toyota', 'Innova Crysta', 'SUV', 'Diesel', 'Manual', 7, 'MH12OP9012', 3500.00, 'Spacious MPV perfect for group travel and family outings.', 'available');

-- Sample User (password: User@123)
INSERT INTO users (full_name, email, phone, password, role, status) VALUES
('Demo User', 'user@example.com', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'active');
