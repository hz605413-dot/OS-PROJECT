CREATE DATABASE IF NOT EXISTS os_project;
USE os_project;
CREATE TABLE IF NOT EXISTS tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  status ENUM('pending','in_progress','completed') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO tasks (title, description, status) VALUES
('CPU Scheduling', 'FCFS / SJF / Round Robin', 'pending'),
('Deadlock', 'Deadlock Detection & Avoidance', 'in_progress'),
('Memory Management', 'Paging & Segmentation', 'pending');
