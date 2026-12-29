-- ========================================
-- GRASSROOTS FOOTY DATABASE
-- Database Creation Script
-- ========================================

CREATE DATABASE IF NOT EXISTS grassroots_footy
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE grassroots_footy;

-- 1. USERS
CREATE TABLE users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('COACH', 'PARENT') NOT NULL,
    phone_number VARCHAR(20) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. PLAYERS
CREATE TABLE players (
    player_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    mykid_number CHAR(12) NOT NULL UNIQUE,
    date_of_birth DATE NOT NULL,
    age_category ENUM('U10', 'U12') NOT NULL,
    school_class VARCHAR(50) NOT NULL,
    preferred_position VARCHAR(50) NULL,
    emergency_contact_name VARCHAR(100) NOT NULL,
    emergency_contact_phone VARCHAR(20) NOT NULL,
    status ENUM('ACTIVE', 'INACTIVE') NOT NULL DEFAULT 'ACTIVE',
    parent_id INT UNSIGNED NULL,

    CONSTRAINT fk_players_parent
        FOREIGN KEY (parent_id)
        REFERENCES users(user_id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- 3. TRAINING_SESSIONS
CREATE TABLE training_sessions (
    session_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    target_squad ENUM('U10', 'U12') NOT NULL,
    training_focus VARCHAR(150) NOT NULL,
    coach_id INT UNSIGNED NOT NULL,

    CONSTRAINT fk_sessions_coach
        FOREIGN KEY (coach_id)
        REFERENCES users(user_id),

    CONSTRAINT chk_session_time
        CHECK (end_time > start_time)
) ENGINE=InnoDB;

-- 4. ATTENDANCE
CREATE TABLE attendance (
    session_id INT UNSIGNED NOT NULL,
    player_id INT UNSIGNED NOT NULL,
    status ENUM('PRESENT', 'ABSENT', 'LATE') NOT NULL,
    remarks VARCHAR(255) NULL,
    marked_by INT UNSIGNED NOT NULL,

    PRIMARY KEY (session_id, player_id),

    CONSTRAINT fk_attendance_session
        FOREIGN KEY (session_id)
        REFERENCES training_sessions(session_id),
    
    CONSTRAINT fk_attendance_player
        FOREIGN KEY (player_id)
        REFERENCES players(player_id),

    CONSTRAINT fk_attendance_marker
        FOREIGN KEY (marked_by)
        REFERENCES users(user_id)
) ENGINE=InnoDB;

-- 5. FITNESS_RECORDS
CREATE TABLE fitness_records (
    fitness_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sprint_time_seconds DECIMAL(5,2) NOT NULL,
    stamina_laps INT UNSIGNED NOT NULL,
    agility_drill_rating TINYINT UNSIGNED NOT NULL,
    overall_score DECIMAL(5,2) NOT NULL,
    recorded_date DATE NOT NULL,
    player_id INT UNSIGNED NOT NULL,
    recorded_by INT UNSIGNED NOT NULL,
    session_id INT UNSIGNED NULL,

    CONSTRAINT fk_fitness_player
        FOREIGN KEY (player_id)
        REFERENCES players(player_id),

    CONSTRAINT fk_fitness_recorder
        FOREIGN KEY (recorded_by)
        REFERENCES users(user_id),
    
    CONSTRAINT fk_fitness_session
        FOREIGN KEY (session_id)
        REFERENCES training_sessions(session_id)
        ON DELETE SET NULL,
    
    CONSTRAINT chk_sprint_time
        CHECK (sprint_time_seconds > 0),
    
    CONSTRAINT chk_stamina_laps
        CHECK (stamina_laps >= 0),
    
    CONSTRAINT chk_agility_rating
        CHECK (agility_drill_rating BETWEEN 1 AND 10),

    CONSTRAINT chk_overall_score
        CHECK (overall_score >= 0)
) ENGINE=InnoDB;

-- 6. MSSD_EXPORT
CREATE TABLE mssd_export (
    mssd_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    squad_category ENUM('U10', 'U12') NOT NULL,
    selection_year YEAR NOT NULL,
    exported_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    approved_by INT UNSIGNED NOT NULL,

    CONSTRAINT fk_mssd_approver
        FOREIGN KEY (approved_by)
        REFERENCES users(user_id)
) ENGINE=InnoDB;

-- 7. MSSD_EXPORT_PLAYERS
CREATE TABLE mssd_export_players (
    mssd_id INT UNSIGNED NOT NULL,
    player_id INT UNSIGNED NOT NULL,
    fitness_id INT UNSIGNED NULL,
    qualification_status ENUM('QUALIFIED', 'NOT_QUALIFIED') NOT NULL,

    PRIMARY KEY (mssd_id, player_id),

    CONSTRAINT fk_mssd_players_export
        FOREIGN KEY (mssd_id)
        REFERENCES mssd_export(mssd_id),

    CONSTRAINT fk_mssd_players_player
        FOREIGN KEY (player_id)
        REFERENCES players(player_id),

    CONSTRAINT fk_mssd_players_fitness
        FOREIGN KEY (fitness_id)
        REFERENCES fitness_records(fitness_id)
) ENGINE=InnoDB;