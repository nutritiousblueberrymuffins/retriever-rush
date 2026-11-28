-- Retriever Rush - MySQL schema
-- Database: tonyn1 (studentdb-maria.gl.umbc.edu)

-- Use case: Registration and login (Tony & Erick)
CREATE TABLE IF NOT EXISTS users (
  id INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

-- Use case: Marketplace / food search (Tony)
CREATE TABLE IF NOT EXISTS search_results (
  id INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL,
  searched VARCHAR(255) NOT NULL,
  searched_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);
