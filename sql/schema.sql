-- Creates the demo database. It never drops anything: to start again,
-- delete the job_finder_demo database yourself and import both files.

CREATE DATABASE IF NOT EXISTS job_finder_demo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE job_finder_demo;

CREATE TABLE sectors (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE professions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE technologies (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE job_types (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE languages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    surname VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('employee', 'company', 'admin') NOT NULL,
    is_blocked TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Set by an admin',
    photo VARCHAR(60) NULL COMMENT 'Path inside public. NULL shows an icon',
    profession_id INT UNSIGNED NULL,
    is_working TINYINT(1) NOT NULL DEFAULT 0,
    is_looking TINYINT(1) NOT NULL DEFAULT 1,
    description TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (profession_id) REFERENCES professions (id)
) ENGINE=InnoDB;

-- Recent logins that failed, to stop anyone who tries many passwords.
CREATE TABLE login_attempts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    ip VARCHAR(45) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX (created_at)
) ENGINE=InnoDB;

CREATE TABLE experiences (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    profession_id INT UNSIGNED NOT NULL,
    company_name VARCHAR(50) NOT NULL,
    date_start DATE NOT NULL,
    date_end DATE NULL COMMENT 'NULL means current job',
    description TEXT NULL,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (profession_id) REFERENCES professions (id)
) ENGINE=InnoDB;

-- Each user with the company role owns one company at most.
CREATE TABLE companies (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL UNIQUE,
    sector_id INT UNSIGNED NOT NULL,
    name VARCHAR(50) NOT NULL,
    founded DATE NULL,
    location VARCHAR(50) NOT NULL,
    employees INT UNSIGNED NULL,
    description TEXT NULL,
    banner VARCHAR(60) NULL COMMENT 'Path inside public. NULL shows the standard one',
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (sector_id) REFERENCES sectors (id)
) ENGINE=InnoDB;

CREATE TABLE jobs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_id INT UNSIGNED NOT NULL,
    profession_id INT UNSIGNED NOT NULL,
    type_id INT UNSIGNED NOT NULL,
    salary INT UNSIGNED NOT NULL,
    experience TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Minimum years',
    description TEXT NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1 COMMENT 'Set by the company',
    is_blocked TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Set by an admin',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies (id) ON DELETE CASCADE,
    FOREIGN KEY (profession_id) REFERENCES professions (id),
    FOREIGN KEY (type_id) REFERENCES job_types (id)
) ENGINE=InnoDB;

CREATE TABLE job_technology (
    job_id INT UNSIGNED NOT NULL,
    technology_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (job_id, technology_id),
    FOREIGN KEY (job_id) REFERENCES jobs (id) ON DELETE CASCADE,
    FOREIGN KEY (technology_id) REFERENCES technologies (id)
) ENGINE=InnoDB;

CREATE TABLE job_language (
    job_id INT UNSIGNED NOT NULL,
    language_id INT UNSIGNED NOT NULL,
    level ENUM('A1', 'A2', 'B1', 'B2', 'C1', 'C2') NOT NULL COMMENT 'Minimum CEFR level',
    PRIMARY KEY (job_id, language_id),
    FOREIGN KEY (job_id) REFERENCES jobs (id) ON DELETE CASCADE,
    FOREIGN KEY (language_id) REFERENCES languages (id)
) ENGINE=InnoDB;

CREATE TABLE applications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    job_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    state ENUM('processing', 'advancing', 'hired', 'rejected') NOT NULL DEFAULT 'processing',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (job_id, user_id),
    FOREIGN KEY (job_id) REFERENCES jobs (id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Everything a job card or a job page needs, ready to filter.
CREATE VIEW job_details AS
SELECT
    j.id, j.profession_id, j.type_id, j.salary, j.experience, j.description, j.is_active, j.is_blocked, j.created_at,
    (j.is_blocked = 0 AND u.is_blocked = 0) AS is_visible,
    CASE
        WHEN j.is_blocked THEN 'blocked'
        WHEN u.is_blocked THEN 'company_blocked'
        WHEN j.is_active THEN 'active'
        ELSE 'closed'
    END AS status,
    p.name AS title,
    t.name AS type,
    c.id AS company_id,
    c.name AS company,
    c.location,
    c.sector_id,
    s.name AS sector,
    (SELECT GROUP_CONCAT(tech.name ORDER BY tech.name SEPARATOR ', ')
     FROM job_technology jt
     JOIN technologies tech ON tech.id = jt.technology_id
     WHERE jt.job_id = j.id) AS technologies,
    (SELECT GROUP_CONCAT(CONCAT(l.name, ' ', jl.level) ORDER BY l.name SEPARATOR ', ')
     FROM job_language jl
     JOIN languages l ON l.id = jl.language_id
     WHERE jl.job_id = j.id) AS languages
FROM jobs j
JOIN companies c ON c.id = j.company_id
JOIN sectors s ON s.id = c.sector_id
JOIN users u ON u.id = c.user_id
JOIN professions p ON p.id = j.profession_id
JOIN job_types t ON t.id = j.type_id;
