-- Create database
CREATE DATABASE IF NOT EXISTS sss_personal_record_db;
USE sss_personal_record_db;

-- Main Applicants Table (Personal Information)
CREATE TABLE IF NOT EXISTS applicants (
    applicant_id INT AUTO_INCREMENT PRIMARY KEY,
    
    -- Personal Data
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
    
    -- Contact Information
    mobile VARCHAR(20) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telephone VARCHAR(50),
    
    -- Certification
    printed_name VARCHAR(255),
    certification_date DATE,
    
    -- System fields
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Indexes
    INDEX idx_last_name (last_name),
    INDEX idx_dob (dob),
    INDEX idx_mobile (mobile),
    INDEX idx_email (email),
    INDEX idx_submission_date (submission_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Addresses Table
CREATE TABLE IF NOT EXISTS applicant_addresses (
    address_id INT AUTO_INCREMENT PRIMARY KEY,
    applicant_id INT NOT NULL,
    
    -- Home Address
    address_unit VARCHAR(100),
    address_street VARCHAR(100),
    address_subdivision VARCHAR(100),
    address_barangay VARCHAR(100),
    address_city VARCHAR(100) NOT NULL,
    address_province VARCHAR(100) NOT NULL,
    address_country VARCHAR(100) NOT NULL DEFAULT 'PHILIPPINES',
    address_zip VARCHAR(20) NOT NULL,
    same_as_place_of_birth BOOLEAN DEFAULT FALSE,
    
    created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (applicant_id) REFERENCES applicants(applicant_id) ON DELETE CASCADE,
    INDEX idx_applicant_id (applicant_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Parents Information Table
CREATE TABLE IF NOT EXISTS applicant_parents (
    parent_id INT AUTO_INCREMENT PRIMARY KEY,
    applicant_id INT NOT NULL,
    
    -- Father Information
    father_last_name VARCHAR(100),
    father_first_name VARCHAR(100),
    father_middle_name VARCHAR(100),
    father_suffix VARCHAR(10),
    
    -- Mother Information
    mother_last_name VARCHAR(100),
    mother_first_name VARCHAR(100),
    mother_middle_name VARCHAR(100),
    mother_suffix VARCHAR(10),
    
    created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (applicant_id) REFERENCES applicants(applicant_id) ON DELETE CASCADE,
    INDEX idx_applicant_id (applicant_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Spouse Information Table
CREATE TABLE IF NOT EXISTS applicant_spouse (
    spouse_id INT AUTO_INCREMENT PRIMARY KEY,
    applicant_id INT NOT NULL,
    
    spouse_last_name VARCHAR(100),
    spouse_first_name VARCHAR(100),
    spouse_middle_name VARCHAR(100),
    spouse_suffix VARCHAR(10),
    spouse_dob DATE,
    
    created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (applicant_id) REFERENCES applicants(applicant_id) ON DELETE CASCADE,
    INDEX idx_applicant_id (applicant_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Children/Dependents Table
CREATE TABLE IF NOT EXISTS applicant_children (
    child_id INT AUTO_INCREMENT PRIMARY KEY,
    applicant_id INT NOT NULL,
    
    child_last_name VARCHAR(100),
    child_first_name VARCHAR(100),
    child_middle_name VARCHAR(100),
    child_suffix VARCHAR(10),
    child_dob DATE,
    relationship VARCHAR(50),
    
    created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (applicant_id) REFERENCES applicants(applicant_id) ON DELETE CASCADE,
    INDEX idx_applicant_id (applicant_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Employment Information Table
CREATE TABLE IF NOT EXISTS applicant_employment (
    employment_id INT AUTO_INCREMENT PRIMARY KEY,
    applicant_id INT NOT NULL,
    employment_type VARCHAR(50), -- 'Self-Employed', 'OFW', 'Non-Working Spouse'
    
    -- Self-Employed (SE)
    se_profession VARCHAR(100),
    se_year_started VARCHAR(10),
    se_monthly_earnings DECIMAL(12,2),
    
    -- Overseas Filipino Worker (OFW)
    ofw_foreign_address TEXT,
    ofw_monthly_earnings DECIMAL(12,2),
    
    -- Non-Working Spouse (NWS)
    nws_spouse_sss VARCHAR(20),
    nws_spouse_income DECIMAL(12,2),
    flexi_fund VARCHAR(10),
    
    created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (applicant_id) REFERENCES applicants(applicant_id) ON DELETE CASCADE,
    INDEX idx_applicant_id (applicant_id),
    INDEX idx_employment_type (employment_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Certification/Additional Info Table
CREATE TABLE IF NOT EXISTS applicant_certification (
    certification_id INT AUTO_INCREMENT PRIMARY KEY,
    applicant_id INT NOT NULL,
    
    additional_sheet BOOLEAN DEFAULT FALSE,
    
    created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (applicant_id) REFERENCES applicants(applicant_id) ON DELETE CASCADE,
    INDEX idx_applicant_id (applicant_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Data for Testing
INSERT INTO applicants (
    last_name, first_name, middle_name, dob, sex, civil_status,
    nationality, place_of_birth, printed_name, certification_date,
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
    'JUAN SANTOS DELA CRUZ',
    '2024-01-15',
    '09171234567',
    'juan.delacruz@example.com'
);

INSERT INTO applicant_addresses (
    applicant_id, address_unit, address_street, address_subdivision,
    address_barangay, address_city, address_province, 
    address_country, address_zip, same_as_place_of_birth
) VALUES (
    1, 
    '123 Sample St.',
    'Main Street',
    'Sample Subdivision',
    'Barangay Sample',
    'MANILA',
    'METRO MANILA',
    'PHILIPPINES',
    '1000',
    FALSE
);

INSERT INTO applicant_parents (
    applicant_id,
    father_last_name, father_first_name, father_middle_name,
    mother_last_name, mother_first_name, mother_middle_name
) VALUES (
    1,
    'DELA CRUZ', 'JUAN', 'SANTOS',
    'SANTOS', 'MARIA', 'GARCIA'
);

INSERT INTO applicant_certification (
    applicant_id, additional_sheet
) VALUES (1, FALSE);