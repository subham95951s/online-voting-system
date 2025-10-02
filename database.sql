CREATE DATABASE voting_system;
USE voting_system;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(50),
    has_voted INT DEFAULT 0
);

CREATE TABLE candidates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    votes INT DEFAULT 0
);

-- Preloaded candidates
INSERT INTO candidates (name,votes) VALUES
('Mohan',0),
('Rudra',0),
('Adi',0);
