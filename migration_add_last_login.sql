-- =====================================================
-- Migration: Add last_login_at column to users table
-- Purpose: Track user login activity for auto-deletion after 30 days of inactivity
-- =====================================================

-- Add last_login_at column
ALTER TABLE users 
ADD COLUMN IF NOT EXISTS last_login_at TIMESTAMP WITH TIME ZONE;

-- Set initial value for existing users to created_at
UPDATE users 
SET last_login_at = created_at 
WHERE last_login_at IS NULL;

-- Create index for performance
CREATE INDEX IF NOT EXISTS idx_users_last_login_at ON users(last_login_at);

-- Comment
COMMENT ON COLUMN users.last_login_at IS 'Timestamp of last successful login. Used for auto-deletion after 30 days of inactivity';
