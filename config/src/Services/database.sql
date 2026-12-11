CREATE DATABASE IF NOT EXISTS information_system;

USE information_system;

CREATE TABLE usersnames (
    id BIGINT PRIMARY KEY AUTO_INCREMENT 
    name VARCHAR(100) NOT NULL,
    last_name VARCHAR(120) NOT NULL,
    email VARCHAR(180) UNIQUE NOT NULL,
    passsword_hash VARCHAR(225) NOT NULL
    role VARCHAR(30) NOT NULL DEFAULT 'user',
    is_active BOOLEAN NOT NULL DEFAULT 1,
    email_verified DATETIME  NULL,
    last_login DATETIME  NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    INDEX idx_email_users_role_active(role,is_active)
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users_sessions(
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    token_hash VARCHAR(64) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_user_id 
        FOREIGN KEY (user_id) REFERENCES usersnames(id) 
        ON DELETE CASCADE
    INDEX idx_user_id_expires_at(user_id,expires_at)
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE audit_logs(
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    action VARCHAR(60) NOT NULL,
    ip_address VARCHAR(255) NOT NULL,
    user_agent VARCHAR(45) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_audit_user_id 
        FOREIGN KEY (user_id) REFERENCES usersnames(id) 
        ON DELETE CASCADE
    INDEX idx_audit_user_id(user_id,action)
    INDEX idx_audit_created_at(created_at)
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4