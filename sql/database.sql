-- Create database
CREATE DATABASE IF NOT EXISTS event_registration_system;
USE event_registration_system;

-- 1. Users table
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. Events table
CREATE TABLE events (
    event_id INT PRIMARY KEY AUTO_INCREMENT,
    event_name VARCHAR(100) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    capacity INT NOT NULL,
    location VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 3. Categories table
CREATE TABLE categories (
    category_id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    color_code VARCHAR(7) DEFAULT '#3498db',
    is_active BOOLEAN DEFAULT TRUE,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 4. Registrations table
CREATE TABLE registrations (
    registration_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    category_id INT,
    registration_date DATE NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL
);

-- 5. Payments table
CREATE TABLE payments (
    payment_id INT PRIMARY KEY AUTO_INCREMENT,
    registration_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash', 'card', 'bank_transfer', 'online', 'gcash', 'maya') NOT NULL,
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    transaction_id VARCHAR(100),
    payment_date DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (registration_id) REFERENCES registrations(registration_id) ON DELETE CASCADE
);

-- Insert sample data
INSERT INTO categories (category_name, description, color_code, display_order) VALUES
('Conference', 'Professional conferences and seminars', '#3498db', 1),
('Workshop', 'Hands-on training sessions', '#e74c3c', 2),
('Networking', 'Networking events and meetups', '#2ecc71', 3),
('Webinar', 'Online seminars and presentations', '#f39c12', 4);

INSERT INTO users (username, email, full_name, phone) VALUES
('john_doe', 'john@example.com', 'John Doe', '0917-123-4567'),
('jane_smith', 'jane@example.com', 'Jane Smith', '0918-765-4321'),
('bob_wilson', 'bob@example.com', 'Bob Wilson', '0922-555-1234'),
('alice_brown', 'alice@example.com', 'Alice Brown', '0933-888-9999');

INSERT INTO events (event_name, description, event_date, event_time, capacity, location) VALUES
('Tech Conference 2024', 'Annual technology conference with industry experts', '2024-12-15', '09:00:00', 500, 'SMX Convention Center'),
('Web Development Workshop', 'Learn modern web development with PHP and JavaScript', '2024-11-20', '14:00:00', 50, 'Online (Zoom)'),
('Business Networking Mixer', 'Connect with professionals and expand your network', '2024-11-25', '18:00:00', 100, 'Makati City Hotel'),
('AI Summit', 'Artificial Intelligence and Machine Learning conference', '2024-12-05', '10:00:00', 300, 'BGC Tech Hub');

-- Insert sample registrations
INSERT INTO registrations (user_id, event_id, category_id, registration_date, status, notes) VALUES
(1, 1, 1, '2024-10-01', 'confirmed', 'Early bird registration'),
(2, 2, 2, '2024-10-05', 'pending', 'Waiting for payment'),
(3, 3, 3, '2024-10-10', 'confirmed', 'Plus one guest'),
(4, 4, 1, '2024-10-12', 'confirmed', 'Speaker at the event');

-- Insert sample payments (in Philippine Peso)
INSERT INTO payments (registration_id, amount, payment_method, payment_status, transaction_id, payment_date) VALUES
(1, 2999.99, 'card', 'completed', 'TXN123456', '2024-10-01 10:30:00'),
(3, 500.00, 'cash', 'completed', NULL, '2024-10-10 15:45:00'),
(4, 1999.99, 'gcash', 'pending', 'TXN789012', NULL);