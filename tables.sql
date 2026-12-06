
-- Registration and login (Tony & Erick)
CREATE TABLE IF NOT EXISTS users (
  id INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

-- Marketplace / food search (Tony)
CREATE TABLE IF NOT EXISTS search_results (
  id INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL,
  searched VARCHAR(255) NOT NULL,
  searched_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

-- Sample data so pages aren't blank when graded (Tony)
INSERT INTO users (name, email, `password`) VALUES
('Test Student', 'test@umbc.edu', 'test1234');

INSERT INTO search_results (username, searched) VALUES
('test@umbc.edu', 'burger'),
('test@umbc.edu', 'bagel'),
('test@umbc.edu', 'pizza'),
('test@umbc.edu', 'poke bowl'),
('test@umbc.edu', 'fries'),
('test@umbc.edu', 'coffee');
