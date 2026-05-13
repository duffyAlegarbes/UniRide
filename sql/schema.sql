CREATE DATABASE IF NOT EXISTS uniride_db;
USE uniride_db;

-- 1. SUPERTYPE: Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. SUBTYPE: Students (Linked to Users)
CREATE TABLE students (
    user_id INT PRIMARY KEY,
    wallet_balance DECIMAL(10, 2) DEFAULT 0.00,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. SUBTYPE: Admins (Linked to Users)
CREATE TABLE admins (
    user_id INT PRIMARY KEY,
    department VARCHAR(100),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Routes
CREATE TABLE routes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    origin VARCHAR(100) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    fare DECIMAL(10, 2) NOT NULL
) ENGINE=InnoDB;

-- 5. Buses
CREATE TABLE buses (
    plate_number VARCHAR(20) PRIMARY KEY,
    model VARCHAR(50),
    capacity INT DEFAULT 50
) ENGINE=InnoDB;

-- 6. Schedules
CREATE TABLE schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    route_id INT,
    plate_number VARCHAR(20),
    departure_time DATETIME NOT NULL,
    status ENUM('scheduled', 'in_transit', 'completed', 'cancelled') DEFAULT 'scheduled',
    FOREIGN KEY (route_id) REFERENCES routes(id),
    FOREIGN KEY (plate_number) REFERENCES buses(plate_number)
) ENGINE=InnoDB;

-- 7. Bookings (Implementing Business Rules)
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    schedule_id INT,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'cancelled', 'refunded') DEFAULT 'active',
    qr_code VARCHAR(255) UNIQUE,
    FOREIGN KEY (student_id) REFERENCES students(user_id),
    FOREIGN KEY (schedule_id) REFERENCES schedules(id),
    -- Prevent duplicate bookings for the same schedule by the same student
    UNIQUE KEY unique_student_schedule (student_id, schedule_id)
) ENGINE=InnoDB;

-- Indexing for performance
CREATE INDEX idx_schedule_time ON schedules(departure_time);
CREATE INDEX idx_booking_status ON bookings(status);