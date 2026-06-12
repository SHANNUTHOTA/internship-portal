-- Fix evaluations table type column
-- This script renames 'type' to 'evaluation_type' if needed

-- Check if column 'type' exists and rename it to 'evaluation_type'
ALTER TABLE evaluations 
CHANGE COLUMN `type` `evaluation_type` ENUM('weekly', 'mid_term', 'final') NOT NULL;

-- If the above fails because column is already named 'evaluation_type', 
-- then just ensure the ENUM values are correct
ALTER TABLE evaluations 
MODIFY COLUMN `evaluation_type` ENUM('weekly', 'mid_term', 'final') NOT NULL;
