CREATE DATABASE IF NOT EXISTS user_accounts CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE user_accounts;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (username, email, password_hash)
SELECT 'admin', 'admin@example.com', '$2y$12$jCDJFNi4IVLOmtIhheQsoO7nZ5e58vNDf.MbLRImmnRfBmiY9l/OW'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE username = 'admin' OR email = 'admin@example.com'
);
