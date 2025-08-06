CREATE DATABASE joshuadb;
USE joshuadb;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

INSERT INTO users (name) VALUES ('David'), ('Ace'), ('Vince'), ('Joshua');

