
-- Initialize schema and seed data for SQLi CTF
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS notes;
DROP TABLE IF EXISTS flags;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL
);

CREATE TABLE notes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  note TEXT,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE flags (
  id INT AUTO_INCREMENT PRIMARY KEY,
  challenge VARCHAR(50) UNIQUE,
  flag VARCHAR(100) NOT NULL
);

INSERT INTO users (username, password) VALUES
('admin', 'supersecret'),
('alice', 'wonderland'),
('bob', 'builder'),
('charlie', 'chocolate');

INSERT INTO products (name, price) VALUES
('USB Rubber Duck', 29.99),
('Lockpick Set', 49.50),
('Cyber Hoodie', 39.00),
('Blue Team Mug', 12.49),
('Pentest Notebook', 8.99),
('CTF Sticker Pack', 6.00);

INSERT INTO notes (user_id, note) VALUES
(1, 'Admin todo: rotate DB creds'),
(2, 'I love tea : )'),
(3, 'Build, fix, repeat'),
(4, 'Chocolate solves bugs');

INSERT INTO flags (challenge, flag) VALUES
('login', 'flag{login_bypass_solved}'),
('search', 'flag{union_select_works}'),
('product', 'flag{numeric_injection_achieved}'),
('blind', 'flag{time_based_blind_master}');
