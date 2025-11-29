-- RwenzoriGo Database Schema
CREATE DATABASE rwenzorigox;
USE rwenzorigox;

-- Users Table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    address TEXT,
    profile_image VARCHAR(255),
    user_type ENUM('user', 'courier', 'admin') DEFAULT 'user',
    status ENUM('active', 'inactive', 'pending') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Courier Details Table
CREATE TABLE couriers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    vehicle_type VARCHAR(50),
    vehicle_photos TEXT,
    national_id VARCHAR(50),
    id_document VARCHAR(255),
    license_number VARCHAR(100),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    approval_date TIMESTAMP NULL,
    total_earnings DECIMAL(10,2) DEFAULT 0.00,
    available_balance DECIMAL(10,2) DEFAULT 0.00,
    payout_phone VARCHAR(20),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Parcel Categories Table
CREATE TABLE parcel_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    base_price DECIMAL(8,2) NOT NULL,
    description TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active'
);

-- Pricing Configuration Table
CREATE TABLE pricing_config (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    size_range VARCHAR(50),
    weight_range VARCHAR(50),
    distance_range VARCHAR(50),
    price DECIMAL(8,2) NOT NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES parcel_categories(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Orders Table
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(20) UNIQUE NOT NULL,
    user_id INT,
    courier_id INT,
    category_id INT,
    pickup_address TEXT NOT NULL,
    delivery_address TEXT NOT NULL,
    recipient_name VARCHAR(100) NOT NULL,
    recipient_phone VARCHAR(20) NOT NULL,
    parcel_size VARCHAR(50),
    parcel_weight DECIMAL(8,2),
    distance DECIMAL(8,2),
    calculated_price DECIMAL(10,2),
    payment_method ENUM('pesapal', 'cod', 'ussd') DEFAULT 'cod',
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    order_status ENUM('pending', 'accepted', 'picked_up', 'in_transit', 'delivered', 'cancelled') DEFAULT 'pending',
    pickup_image VARCHAR(255),
    delivery_proof VARCHAR(255),
    rider_earnings DECIMAL(8,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (courier_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES parcel_categories(id)
);

-- Earnings & Payouts Table
CREATE TABLE earnings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    courier_id INT,
    order_id INT,
    amount DECIMAL(8,2) NOT NULL,
    status ENUM('pending', 'available', 'requested', 'paid') DEFAULT 'pending',
    payout_request_date TIMESTAMP NULL,
    payout_processed_date TIMESTAMP NULL,
    processed_by INT,
    FOREIGN KEY (courier_id) REFERENCES users(id),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (processed_by) REFERENCES users(id)
);

-- News Table
CREATE TABLE news (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255),
    author_id INT,
    status ENUM('published', 'draft') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id)
);

-- Careers Table
CREATE TABLE careers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    requirements TEXT,
    location VARCHAR(100),
    job_type VARCHAR(50),
    status ENUM('open', 'closed') DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Job Applications Table
CREATE TABLE job_applications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    career_id INT,
    applicant_name VARCHAR(100) NOT NULL,
    applicant_email VARCHAR(100) NOT NULL,
    applicant_phone VARCHAR(20) NOT NULL,
    cover_letter TEXT,
    resume_path VARCHAR(255),
    status ENUM('pending', 'reviewed', 'rejected', 'accepted') DEFAULT 'pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (career_id) REFERENCES careers(id)
);

-- Gallery Table
CREATE TABLE gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255),
    image_path VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    status ENUM('active', 'inactive') DEFAULT 'active',
    uploaded_by INT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES users(id)
);

-- Notifications Table
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('order', 'system', 'payment', 'payout') DEFAULT 'system',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Admin Settings Table
CREATE TABLE admin_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT NOT NULL,
    description TEXT,
    updated_by INT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (updated_by) REFERENCES users(id)
);

-- Insert Default Admin User
INSERT INTO users (name, email, phone, password, user_type, status) 
VALUES ('Ivan Admin', 'ivan@rwenzorigox.com', '+256700000000', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');

-- Insert Sample Categories
INSERT INTO parcel_categories (name, base_price, description) VALUES
('Documents', 5.00, 'Letters, contracts, certificates'),
('Small Packages', 8.00, 'Books, small electronics, clothing'),
('Medium Packages', 15.00, 'Shoes, small appliances'),
('Large Packages', 25.00, 'Furniture, large electronics'),
('Fragile Items', 20.00, 'Glass, ceramics, sensitive equipment'),
('Food & Perishables', 12.00, 'Restaurant meals, groceries');

-- Insert Sample Pricing Config
INSERT INTO pricing_config (category_id, size_range, weight_range, distance_range, price) VALUES
(1, 'small', '0-1kg', '0-5km', 5.00),
(2, 'small', '1-5kg', '0-5km', 8.00),
(3, 'medium', '5-10kg', '0-5km', 15.00),
(4, 'large', '10-20kg', '0-5km', 25.00);