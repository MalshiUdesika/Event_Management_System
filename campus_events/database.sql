-- ========================================
-- Campus Event Management System
-- Database Setup Script
-- File: database.sql
-- ========================================

-- Create Database
CREATE DATABASE IF NOT EXISTS campus_events CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_events;

-- Drop existing tables if they exist
DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS users;

-- ========================================
-- Table: users
-- ========================================
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') DEFAULT 'student',
    phone VARCHAR(20),
    department VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================
-- Table: events
-- ========================================
CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    venue VARCHAR(200) NOT NULL,
    category VARCHAR(50) DEFAULT 'General',
    max_participants INT DEFAULT NULL,
    created_by INT,
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_date (date),
    INDEX idx_status (status),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================
-- Table: registrations
-- ========================================
CREATE TABLE registrations (
    reg_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    status ENUM('registered', 'attended', 'cancelled') DEFAULT 'registered',
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE,
    UNIQUE KEY unique_registration (user_id, event_id),
    INDEX idx_user (user_id),
    INDEX idx_event (event_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================
-- Insert Default Admin User
-- Email: admin@campus.edu
-- Password: admin123
-- ========================================
INSERT INTO users (name, email, password, role, department) VALUES 
('System Administrator', 'admin@campus.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Administration');

-- ========================================
-- Insert Sample Student Users
-- All passwords: student123
-- ========================================
INSERT INTO users (name, email, password, role, phone, department) VALUES 
('John Doe', 'john@campus.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', '1234567890', 'Computer Science'),
('Jane Smith', 'jane@campus.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', '0987654321', 'Engineering'),
('Mike Wilson', 'mike@campus.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', '5551234567', 'Business'),
('Sarah Johnson', 'sarah@campus.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', '5559876543', 'Arts');

-- ========================================
-- Insert Sample Events
-- ========================================
INSERT INTO events (event_name, description, date, time, venue, category, max_participants, created_by, status) VALUES 
('Tech Fest 2025', 'Annual technology festival featuring coding competitions, hackathons, tech talks, and workshops by industry experts. Join us for an exciting day of innovation and learning.', '2025-12-15', '09:00:00', 'Main Auditorium', 'Technical', 500, 1, 'upcoming'),

('Cultural Night', 'Celebrate diversity with music, dance, drama, and cultural performances from students around the world. Experience the rich tapestry of global cultures on our campus.', '2025-12-20', '18:00:00', 'Open Air Theatre', 'Cultural', 300, 1, 'upcoming'),

('Sports Day 2025', 'Inter-department sports competition featuring cricket, football, basketball, volleyball, and track events. Show your athletic spirit and compete for glory!', '2025-12-10', '08:00:00', 'Sports Complex', 'Sports', 200, 1, 'upcoming'),

('Career Fair 2025', 'Meet top recruiters and explore career opportunities with leading companies, startups, and organizations. Bring your resume and dress professionally.', '2025-12-18', '10:00:00', 'Convention Center', 'Career', 1000, 1, 'upcoming'),

('Science Exhibition', 'Showcase of innovative projects and research work by students from various departments. Present your ideas and explore cutting-edge research.', '2025-12-22', '11:00:00', 'Science Block', 'Academic', 150, 1, 'upcoming'),

('Workshop: Web Development', 'Learn modern web development with React, Node.js, and MongoDB. Hands-on session for beginners and intermediate learners.', '2025-12-12', '14:00:00', 'Computer Lab 1', 'Workshop', 50, 1, 'upcoming'),

('Music Concert', 'Live music performances by student bands and solo artists. Enjoy an evening of melodies, rhythms, and great vibes.', '2025-12-25', '19:00:00', 'Main Auditorium', 'Cultural', 400, 1, 'upcoming'),

('Debate Competition', 'Inter-college debate competition on contemporary issues. Sharpen your critical thinking and public speaking skills.', '2025-12-14', '15:00:00', 'Seminar Hall', 'Academic', 100, 1, 'upcoming');

-- ========================================
-- Insert Sample Registrations
-- ========================================
INSERT INTO registrations (user_id, event_id, status) VALUES 
(2, 1, 'registered'),
(2, 3, 'registered'),
(2, 6, 'registered'),
(3, 1, 'registered'),
(3, 2, 'registered'),
(3, 4, 'registered'),
(4, 2, 'registered'),
(4, 5, 'registered'),
(5, 1, 'registered'),
(5, 7, 'registered');

-- ========================================
-- Verification Queries
-- ========================================
-- Count users by role
SELECT role, COUNT(*) as count FROM users GROUP BY role;

-- Count events by status
SELECT status, COUNT(*) as count FROM events GROUP BY status;

-- Count total registrations
SELECT COUNT(*) as total_registrations FROM registrations;

-- Show all tables
SHOW TABLES;

-- ========================================
-- End of database.sql
-- ========================================