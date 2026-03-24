-- Add missing columns to users table
ALTER TABLE users ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP;

-- Add missing columns to user_activity table
ALTER TABLE user_activity ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP;
ALTER TABLE user_activity ADD COLUMN timestamp DATETIME DEFAULT CURRENT_TIMESTAMP;
