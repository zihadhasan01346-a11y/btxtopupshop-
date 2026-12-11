CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(80) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
 balance DECIMAL(10,2) NOT NULL DEFAULT 0.00,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE packages (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(100) NOT NULL,
 diamonds INT NOT NULL,
 price DECIMAL(10,2) NOT NULL,
 active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE orders (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 player_uid VARCHAR(40) NOT NULL,
 package_id INT NOT NULL,
 amount DECIMAL(10,2) NOT NULL,
 status ENUM('pending','processing','completed','rejected') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id),
 FOREIGN KEY (package_id) REFERENCES packages(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE deposits (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 method ENUM('bKash','Nagad','Rocket') NOT NULL,
 sender_number VARCHAR(20) NOT NULL,
 transaction_ref VARCHAR(80) NOT NULL,
 amount DECIMAL(10,2) NOT NULL,
 status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO packages (title,diamonds,price) VALUES
('Starter Pack',25,25.00),
('Popular Pack',50,45.00),
('Value Pack',115,95.00),
('Mega Pack',240,190.00);
