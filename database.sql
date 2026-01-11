-- Create database
CREATE DATABASE IF NOT EXISTS sss_personal_record_db;
USE sss_personal_record_db;

-- Create table for SSS Personal Record form submissions
CREATE TABLE IF NOT EXISTS sss_personal_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    -- Personal Information
    last_name VARCHAR(100) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    middle_name VARCHAR(100),
    suffix VARCHAR(10),
    dob DATE NOT NULL,
    sex ENUM('Male', 'Female') NOT NULL,
    civil_status VARCHAR(50) NOT NULL,
    tin VARCHAR(50),
    nationality VARCHAR(100) NOT NULL,
    religion VARCHAR(100),
    place_of_birth TEXT NOT NULL,
    same_as_home_address BOOLEAN DEFAULT FALSE,
    
    -- Home Address
    address_unit VARCHAR(100),
    address_street VARCHAR(100),
    address_subdivision VARCHAR(100),
    address_barangay VARCHAR(100),
    address_city VARCHAR(100) NOT NULL,
    address_province VARCHAR(100) NOT NULL,
    address_country VARCHAR(100) NOT NULL DEFAULT 'PHILIPPINES',
    address_zip VARCHAR(20) NOT NULL,
    
    -- Contact Information
    mobile VARCHAR(20) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telephone VARCHAR(50),
    
    -- Parents Information
    father_last_name VARCHAR(100),
    father_first_name VARCHAR(100),
    father_middle_name VARCHAR(100),
    father_suffix VARCHAR(10),
    
    mother_last_name VARCHAR(100),
    mother_first_name VARCHAR(100),
    mother_middle_name VARCHAR(100),
    mother_suffix VARCHAR(10),
    
    -- Spouse Information
    spouse_last_name VARCHAR(100),
    spouse_first_name VARCHAR(100),
    spouse_middle_name VARCHAR(100),
    spouse_suffix VARCHAR(10),
    spouse_dob DATE,
    
    -- Child Information
    child1_last_name VARCHAR(100),
    child1_first_name VARCHAR(100),
    child1_middle_name VARCHAR(100),
    child1_suffix VARCHAR(10),
    child1_dob DATE,
    child1_relationship VARCHAR(50),
    
    -- Employment Information
    se_profession VARCHAR(100),
    se_year_started VARCHAR(10),
    se_monthly_earnings DECIMAL(12,2),
    
    ofw_foreign_address TEXT,
    ofw_monthly_earnings DECIMAL(12,2),
    
    nws_spouse_sss VARCHAR(20),
    nws_spouse_income DECIMAL(12,2),
    flexi_fund VARCHAR(10),
    
    -- Certification
    printed_name VARCHAR(255),
    certification_date DATE,
    additional_sheet BOOLEAN DEFAULT FALSE,
    
    -- System fields
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Indexes for better performance
    INDEX idx_last_name (last_name),
    INDEX idx_dob (dob),
    INDEX idx_mobile (mobile),
    INDEX idx_email (email),
    INDEX idx_submission_date (submission_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data for testing
INSERT INTO sss_personal_records (
    last_name, first_name, middle_name, dob, sex, civil_status,
    nationality, place_of_birth, same_as_home_address,
    address_city, address_province, address_country, address_zip,
    mobile, email
) VALUES (
    'DELA CRUZ',
    'JUAN',
    'SANTOS',
    '1990-05-15',
    'Male',
    'Single',
    'FILIPINO',
    'MANILA, METRO MANILA, PHILIPPINES',
    FALSE,
    'MANILA',
    'METRO MANILA',
    'PHILIPPINES',
    '1000',
    '09171234567',
    'juan.delacruz@example.com'
);