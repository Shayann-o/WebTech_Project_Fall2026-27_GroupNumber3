

CREATE TABLE clubs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    club_name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE treasurers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(30) NOT NULL,
    member_id VARCHAR(30),
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    club_id INT NOT NULL,
    current_position VARCHAR(50),
    experience TEXT,
    statement TEXT,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (club_id) REFERENCES clubs(id)
);

CREATE TABLE budgets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    club_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    total_amount DECIMAL(12,2) NOT NULL,
    period ENUM('Monthly', 'Semester', 'Annual', 'Custom') NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    description TEXT,
    status ENUM('Active', 'Closed') DEFAULT 'Active',
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (club_id) REFERENCES clubs(id),
    FOREIGN KEY (created_by) REFERENCES treasurers(id),
    CHECK (total_amount > 0),
    CHECK (end_date >= start_date)
);

CREATE TABLE budget_allocations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    budget_id INT NOT NULL,
    category ENUM(
        'Events', 'Workshops', 'Equipment', 'Marketing', 'Other'
    ) NOT NULL,
    description TEXT,
    allocated_amount DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (budget_id) REFERENCES budgets(id),
    CHECK (allocated_amount > 0)
);

CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    club_id INT NOT NULL,
    budget_id INT,
    allocation_id INT,
    recorded_by INT NOT NULL,
    transaction_type ENUM('Income', 'Expense') NOT NULL,
    category ENUM(
        'Membership Fee',
        'Event Registration',
        'Sponsorship',
        'Donation',
        'Event Expenses',
        'Equipment',
        'Transportation',
        'Other'
    ) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    transaction_date DATE NOT NULL,
    description TEXT,
    reference_no VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (club_id) REFERENCES clubs(id),
    FOREIGN KEY (budget_id) REFERENCES budgets(id),
    FOREIGN KEY (allocation_id) REFERENCES budget_allocations(id),
    FOREIGN KEY (recorded_by) REFERENCES treasurers(id),
    CHECK (amount > 0)
);

CREATE TABLE report_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    club_id INT NOT NULL,
    requested_by INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    report_type VARCHAR(60) NOT NULL,
    period ENUM('Monthly', 'Semester', 'Annual', 'Custom') NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    purpose TEXT,
    include_income BOOLEAN DEFAULT TRUE,
    include_expenses BOOLEAN DEFAULT TRUE,
    include_budget BOOLEAN DEFAULT TRUE,
    include_transactions BOOLEAN DEFAULT FALSE,
    include_events BOOLEAN DEFAULT FALSE,
    format ENUM('PDF', 'Excel') NOT NULL,
    recipient VARCHAR(100) NOT NULL,
    notes TEXT,
    priority ENUM('Normal', 'High', 'Urgent') DEFAULT 'Normal',
    status ENUM('Pending', 'Completed', 'Rejected') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (club_id) REFERENCES clubs(id),
    FOREIGN KEY (requested_by) REFERENCES treasurers(id),
    CHECK (end_date >= start_date)
);
