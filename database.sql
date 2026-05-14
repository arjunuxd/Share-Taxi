-- ============================================
-- Share Taxi - Database Setup
-- ============================================

CREATE DATABASE IF NOT EXISTS share_taxi;
USE share_taxi;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Rides table
CREATE TABLE IF NOT EXISTS rides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    driver_id INT NOT NULL,
    from_location VARCHAR(150) NOT NULL,
    to_location VARCHAR(150) NOT NULL,
    ride_date DATE NOT NULL,
    ride_time TIME NOT NULL,
    seats_available INT NOT NULL DEFAULT 3,
    price_per_seat DECIMAL(10,2) NOT NULL,
    status ENUM('active','full','cancelled') DEFAULT 'active',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (driver_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Bookings table
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ride_id INT NOT NULL,
    passenger_id INT NOT NULL,
    seats_booked INT NOT NULL DEFAULT 1,
    status ENUM('confirmed','cancelled') DEFAULT 'confirmed',
    booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ride_id) REFERENCES rides(id) ON DELETE CASCADE,
    FOREIGN KEY (passenger_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- Sample Data
-- ============================================

-- Sample users (password: password123)
INSERT INTO users (name, email, password, phone) VALUES
('Ravi Kumar', 'ravi@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543210'),
('Priya Sharma', 'priya@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9845678901'),
('Arjun Mehta', 'arjun@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9823456789');

-- Sample rides
INSERT INTO rides (driver_id, from_location, to_location, ride_date, ride_time, seats_available, price_per_seat, notes) VALUES
(1, 'Andheri West', 'Bandra Kurla Complex', CURDATE(), '08:30:00', 3, 80.00, 'AC car, music allowed'),
(2, 'Thane', 'Dadar', CURDATE(), '09:00:00', 2, 120.00, 'No smoking please'),
(1, 'Powai', 'Lower Parel', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '07:45:00', 4, 100.00, 'Comfortable SUV'),
(3, 'Vashi', 'Nariman Point', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '08:00:00', 2, 150.00, 'Toll charges shared'),
(2, 'Malad', 'Goregaon', CURDATE(), '10:00:00', 3, 60.00, 'Quick ride, highway route');
