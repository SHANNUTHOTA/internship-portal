-- Add approval system to users table
-- Run this migration to add approval_status column

USE internship_portal;

-- Add approval_status column to users table
ALTER TABLE users 
ADD COLUMN approval_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending' AFTER status,
ADD COLUMN approved_by BIGINT UNSIGNED NULL AFTER approval_status,
ADD COLUMN approved_at TIMESTAMP NULL AFTER approved_by,
ADD COLUMN rejection_reason TEXT NULL AFTER approved_at;

-- Add foreign key for approved_by (references admin user)
ALTER TABLE users
ADD CONSTRAINT fk_approved_by
FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL;

-- Update existing users to 'approved' status (for backward compatibility)
UPDATE users SET approval_status = 'approved', approved_at = created_at WHERE role = 'admin';
UPDATE users SET approval_status = 'approved', approved_at = created_at WHERE created_at < NOW();

-- Add index for faster queries
ALTER TABLE users ADD INDEX idx_approval_status (approval_status);

-- Add status column to students table for consistency
ALTER TABLE students 
ADD COLUMN status ENUM('active', 'inactive', 'suspended') DEFAULT 'active' AFTER semester;

-- Add status column to faculty table for consistency  
ALTER TABLE faculty
ADD COLUMN status ENUM('active', 'inactive', 'on_leave') DEFAULT 'active' AFTER experience_years;
