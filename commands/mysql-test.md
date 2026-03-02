# MySQL Testing

CREATE DATABASE devops_app;
USE devops_app;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100)
);

INSERT INTO users (name, email)
VALUES ('Aditya', 'aditya@devops.com'),
       ('DevOps', 'cloud@aws.com');

SELECT * FROM users;
