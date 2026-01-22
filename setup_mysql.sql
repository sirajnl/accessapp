-- MySQL Database Schema for ACCESS CREDIT CO OPERATIVE
-- To be imported into InfinityFree phpMyAdmin

CREATE TABLE IF NOT EXISTS staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    role VARCHAR(20) DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    description TEXT,
    details_json TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id INT,
    name VARCHAR(255) NOT NULL,
    place VARCHAR(255),
    phone VARCHAR(50) NOT NULL,
    status VARCHAR(50) DEFAULT 'cool',
    feedback TEXT,
    next_follow_up DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS customer_products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    product_id INT,
    staff_id INT,
    amount DECIMAL(15, 2),
    start_date DATE,
    status VARCHAR(50) DEFAULT 'active',
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Default Admin User (Password: admin123)
INSERT IGNORE INTO staff (name, username, password_hash, role) VALUES 
('Admin', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Initial Products
INSERT IGNORE INTO products (name, category, description, details_json) VALUES 
('Gold Deposit', 'Investment', 'Gold deposit scheme', '{"schemes": [{"per_gram": 4500, "profit": "7% /year"}, {"per_gram": 5000, "profit": "6% /year"}]}'),
('Fixed Deposit', 'Investment', 'High yield fixed deposit', '{"profit_range": "12% to 25% /year"}'),
('Gold Loan', 'Loan', 'Regular Gold Loan', '{"amount": "75% * daily market value", "interest": "8.5 % / 6 months"}'),
('Zero % Gold Loan', 'Loan', 'Zero interest gold loan scheme', '{"gram_rate": 4100, "locking": "6 month or 1 year", "processing_fee": "0.5% in 6 months", "features": "Acknowledgement given to customer"}'),
('Karshika Vaipa Gold Loan', 'Loan', 'Agricultural Gold Loan', '{"gram_rate": 5000, "interest": "4% / year", "withdrawal": "Any time withdrawal", "documents": ["5 cent land tax", "Any other ID proof"]}'),
('Fixed Gold Loan', 'Loan', 'Fixed rate gold loan', '{"gram_rate": 6300, "interest": "12% / year", "withdrawal": "Any time withdrawal"}'),
('Business Loan', 'Loan', 'Commercial Business Loan', '{"amount": 60000, "locking_in_account": 10000, "duration": "120 days", "emi": "520rs for 119 days | 220rs for 1 day", "fine": "150 per day", "interest_amt": 2100, "interest_percent": "3.5%", "documents": ["Customer ID proof", "2 blank checks", "200 stamp paper", "Shop/Municipality License"]}'),
('Mini Investment', 'Investment', 'Monthly mini investment scheme', '{"duration": "20 months", "schemes": [{"monthly": 500, "return_cash": 10500}, {"monthly": 1000, "return_cash": 21000}, {"monthly": 1500, "return_cash": 31500}, {"monthly": 2500, "return_cash": 52500}, {"monthly": 5000, "return_cash": 105500}, {"monthly": 10000, "return_cash": 211000}]}');
