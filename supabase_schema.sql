-- =====================================================
-- Supabase Database Schema
-- Sistem Absensi Magang
-- PostgreSQL Syntax for Supabase
-- =====================================================

-- Enable UUID extension
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";

-- =====================================================
-- 1. USERS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    division VARCHAR(100),
    internship_start_date DATE,
    internship_end_date DATE,
    profile_photo VARCHAR(255) DEFAULT 'default.jpg',
    role VARCHAR(20) DEFAULT 'user' CHECK (role IN ('user', 'admin')),
    last_login_at TIMESTAMP WITH TIME ZONE,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Create index for faster queries
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_users_last_login_at ON users(last_login_at);

-- =====================================================
-- 2. ATTENDANCE TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS attendance (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    date DATE NOT NULL,
    status VARCHAR(20) NOT NULL CHECK (status IN ('hadir', 'izin')),
    reason TEXT,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT unique_attendance UNIQUE (user_id, date)
);

-- Create indexes
CREATE INDEX idx_attendance_user_id ON attendance(user_id);
CREATE INDEX idx_attendance_date ON attendance(date);
CREATE INDEX idx_attendance_status ON attendance(status);

-- =====================================================
-- 3. CERTIFICATES TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS certificates (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    certificate_file VARCHAR(255) NOT NULL,
    uploaded_by INTEGER NOT NULL REFERENCES users(id),
    uploaded_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Create indexes
CREATE INDEX idx_certificates_user_id ON certificates(user_id);
CREATE INDEX idx_certificates_uploaded_by ON certificates(uploaded_by);

-- =====================================================
-- 4. TRIGGERS FOR AUTO UPDATE
-- =====================================================

-- Function to update updated_at timestamp
CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = CURRENT_TIMESTAMP;
    RETURN NEW;
END;
$$ language 'plpgsql';

-- Trigger for users table
CREATE TRIGGER update_users_updated_at 
    BEFORE UPDATE ON users 
    FOR EACH ROW 
    EXECUTE FUNCTION update_updated_at_column();

-- =====================================================
-- 5. ROW LEVEL SECURITY (RLS) POLICIES
-- =====================================================

-- NOTE: Since we're using PHP session authentication (not Supabase Auth),
-- we'll disable RLS or use simpler policies.
-- Authentication and authorization are handled at the PHP application level.

-- Option 1: Disable RLS (recommended for PHP session auth)
ALTER TABLE users DISABLE ROW LEVEL SECURITY;
ALTER TABLE attendance DISABLE ROW LEVEL SECURITY;
ALTER TABLE certificates DISABLE ROW LEVEL SECURITY;

-- Option 2: If you want to enable RLS later with Supabase Auth
-- Keep tables with RLS disabled for now, uncomment below when needed:

/*
-- Enable RLS on all tables
ALTER TABLE users ENABLE ROW LEVEL SECURITY;
ALTER TABLE attendance ENABLE ROW LEVEL SECURITY;
ALTER TABLE certificates ENABLE ROW LEVEL SECURITY;

-- Allow service role to bypass RLS
ALTER TABLE users FORCE ROW LEVEL SECURITY;
ALTER TABLE attendance FORCE ROW LEVEL SECURITY;
ALTER TABLE certificates FORCE ROW LEVEL SECURITY;

-- Public read access (adjust based on your needs)
CREATE POLICY "Allow public read access" ON users FOR SELECT USING (true);
CREATE POLICY "Allow public read access" ON attendance FOR SELECT USING (true);
CREATE POLICY "Allow public read access" ON certificates FOR SELECT USING (true);

-- Service role can do everything (for API calls)
CREATE POLICY "Service role can do everything" ON users FOR ALL USING (true);
CREATE POLICY "Service role can do everything" ON attendance FOR ALL USING (true);
CREATE POLICY "Service role can do everything" ON certificates FOR ALL USING (true);
*/

-- =====================================================
-- 6. VIEWS FOR STATISTICS
-- =====================================================

-- View for user statistics
CREATE OR REPLACE VIEW user_statistics AS
SELECT 
    u.id,
    u.username,
    u.full_name,
    u.division,
    COUNT(DISTINCT a.id) as total_attendance,
    COUNT(DISTINCT CASE WHEN a.status = 'hadir' THEN a.id END) as total_hadir,
    COUNT(DISTINCT CASE WHEN a.status = 'izin' THEN a.id END) as total_izin,
    COUNT(DISTINCT c.id) as total_certificates
FROM users u
LEFT JOIN attendance a ON u.id = a.user_id
LEFT JOIN certificates c ON u.id = c.user_id
WHERE u.role = 'user'
GROUP BY u.id, u.username, u.full_name, u.division;

-- View for daily attendance summary
CREATE OR REPLACE VIEW daily_attendance_summary AS
SELECT 
    date,
    COUNT(*) as total_attendance,
    COUNT(CASE WHEN status = 'hadir' THEN 1 END) as total_hadir,
    COUNT(CASE WHEN status = 'izin' THEN 1 END) as total_izin
FROM attendance
GROUP BY date
ORDER BY date DESC;

-- =====================================================
-- 7. INSERT DEFAULT ADMIN
-- =====================================================

-- Insert default admin account
-- Password: admin123 (hashed with PHP password_hash)
INSERT INTO users (username, email, password, full_name, role) 
VALUES (
    'admin', 
    'absenmagangdisperindag@gmail.com', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
    'Administrator', 
    'admin'
) ON CONFLICT (username) DO NOTHING;

-- =====================================================
-- 8. FUNCTIONS FOR COMMON OPERATIONS
-- =====================================================

-- Function to get user attendance stats
CREATE OR REPLACE FUNCTION get_user_attendance_stats(p_user_id INTEGER)
RETURNS TABLE (
    total_attendance BIGINT,
    total_hadir BIGINT,
    total_izin BIGINT,
    attendance_rate NUMERIC
) AS $$
BEGIN
    RETURN QUERY
    SELECT 
        COUNT(*) as total_attendance,
        COUNT(CASE WHEN status = 'hadir' THEN 1 END) as total_hadir,
        COUNT(CASE WHEN status = 'izin' THEN 1 END) as total_izin,
        CASE 
            WHEN COUNT(*) > 0 THEN 
                ROUND((COUNT(CASE WHEN status = 'hadir' THEN 1 END)::NUMERIC / COUNT(*)::NUMERIC) * 100, 2)
            ELSE 0
        END as attendance_rate
    FROM attendance
    WHERE user_id = p_user_id;
END;
$$ LANGUAGE plpgsql;

-- Function to check if user already submitted attendance today
CREATE OR REPLACE FUNCTION has_attendance_today(p_user_id INTEGER)
RETURNS BOOLEAN AS $$
BEGIN
    RETURN EXISTS (
        SELECT 1 FROM attendance 
        WHERE user_id = p_user_id 
        AND date = CURRENT_DATE
    );
END;
$$ LANGUAGE plpgsql;

-- Function to get recent activities
CREATE OR REPLACE FUNCTION get_recent_activities(p_limit INTEGER DEFAULT 10)
RETURNS TABLE (
    id INTEGER,
    user_id INTEGER,
    username VARCHAR,
    full_name VARCHAR,
    date DATE,
    status VARCHAR,
    reason TEXT,
    created_at TIMESTAMP WITH TIME ZONE
) AS $$
BEGIN
    RETURN QUERY
    SELECT 
        a.id,
        a.user_id,
        u.username,
        u.full_name,
        a.date,
        a.status,
        a.reason,
        a.created_at
    FROM attendance a
    JOIN users u ON a.user_id = u.id
    ORDER BY a.created_at DESC
    LIMIT p_limit;
END;
$$ LANGUAGE plpgsql;

-- =====================================================
-- 9. STORAGE BUCKET SETUP (Run in Supabase Dashboard)
-- =====================================================

-- Create storage buckets for profiles and certificates
-- Run these commands in Supabase Dashboard > Storage:

-- Bucket: profiles
-- Public: true
-- Allowed MIME types: image/jpeg, image/png, image/gif
-- Max file size: 5MB

-- Bucket: certificates  
-- Public: false (only authenticated users)
-- Allowed MIME types: application/pdf, image/jpeg, image/png
-- Max file size: 10MB

-- =====================================================
-- 10. GRANT PERMISSIONS
-- =====================================================

-- Grant permissions to default roles
-- This ensures API calls can access tables even with RLS disabled
DO $$ 
BEGIN
    -- Grant to anon role (public API access)
    IF EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'anon') THEN
        GRANT USAGE ON SCHEMA public TO anon;
        GRANT SELECT, INSERT, UPDATE, DELETE ON ALL TABLES IN SCHEMA public TO anon;
        GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO anon;
    END IF;
    
    -- Grant to authenticated role (authenticated users)
    IF EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'authenticated') THEN
        GRANT USAGE ON SCHEMA public TO authenticated;
        GRANT SELECT, INSERT, UPDATE, DELETE ON ALL TABLES IN SCHEMA public TO authenticated;
        GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO authenticated;
    END IF;
    
    -- Grant to service_role (admin access)
    IF EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'service_role') THEN
        GRANT ALL ON SCHEMA public TO service_role;
        GRANT ALL ON ALL TABLES IN SCHEMA public TO service_role;
        GRANT ALL ON ALL SEQUENCES IN SCHEMA public TO service_role;
    END IF;
END $$;

-- =====================================================
-- NOTES:
-- =====================================================
-- 1. Run this SQL in Supabase SQL Editor
-- 2. Create storage buckets manually in Supabase Dashboard
-- 3. RLS is DISABLED - Authentication handled by PHP sessions
-- 4. Update config_supabase.php with your credentials
-- 5. Use SUPABASE_SERVICE_KEY for API calls (bypasses RLS)
-- 6. If you get permission errors, make sure to use service_role key
-- =====================================================

-- =====================================================
-- TROUBLESHOOTING
-- =====================================================
-- If you get "permission denied" errors:
-- 1. Make sure RLS is disabled (see section 5)
-- 2. Use service_role key in config_supabase.php
-- 3. Check that GRANT permissions were executed
-- 
-- If you get "cannot cast uuid to integer":
-- 1. This is fixed - RLS is now disabled
-- 2. Authentication is done in PHP, not Supabase Auth
-- =====================================================
