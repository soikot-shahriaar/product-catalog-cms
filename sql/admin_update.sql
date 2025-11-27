-- Admin Panel Database Updates
-- Run this script to add admin functionality to existing database

USE product_catalog_cms;

-- Add admin role column to users table
ALTER TABLE users ADD COLUMN is_admin BOOLEAN DEFAULT FALSE AFTER password_hash;

-- Update the existing admin user to have admin privileges
UPDATE users SET is_admin = TRUE WHERE username = 'admin';

-- Create admin activity log table
CREATE TABLE admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    target_type ENUM('user', 'product', 'system') NOT NULL,
    target_id INT,
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create indexes for admin logs
CREATE INDEX idx_admin_logs_admin_id ON admin_logs(admin_id);
CREATE INDEX idx_admin_logs_created_at ON admin_logs(created_at);
CREATE INDEX idx_admin_logs_action ON admin_logs(action);

-- Insert sample admin log entry
INSERT INTO admin_logs (admin_id, action, target_type, description) 
SELECT id, 'system_setup', 'system', 'Admin panel initialized' 
FROM users WHERE username = 'admin' LIMIT 1;

