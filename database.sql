-- Lab 2: Task Management API - Database Schema
-- Run this SQL to create your database and table

-- Create database (optional, use your existing DB if needed)
CREATE DATABASE IF NOT EXISTS task_db;
USE task_db;

-- Create tasks table
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data for testing
INSERT INTO tasks (title, description, status) VALUES
('Complete Lab 2', 'Build a CRUD API with MySQL database', 'in_progress'),
('Study for Quiz', 'Review API concepts and mobile development', 'pending'),
('Deploy Application', 'Upload API to server and test endpoints', 'pending');

-- Verify data
SELECT * FROM tasks;
