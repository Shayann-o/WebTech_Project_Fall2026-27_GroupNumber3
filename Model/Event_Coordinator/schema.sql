
CREATE DATABASE IF NOT EXISTS clubkit;

USE clubkit;

CREATE TABLE coordinators
(
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(50) NOT NULL,
    student_id VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    department VARCHAR(50) NOT NULL,
    club_name VARCHAR(100) NOT NULL,
    position VARCHAR(80) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE events
(
    id INT AUTO_INCREMENT PRIMARY KEY,
    coordinator_id INT NOT NULL,
    event_name VARCHAR(150) NOT NULL,
    event_type VARCHAR(50) NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    venue VARCHAR(150) NOT NULL,
    participant_limit INT NOT NULL,
    guest_details VARCHAR(500),
    description TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (coordinator_id)
    REFERENCES coordinators(id)
    ON DELETE CASCADE
);

CREATE TABLE expense_reports
(
    id INT AUTO_INCREMENT PRIMARY KEY,
    coordinator_id INT NOT NULL,
    event_id INT NOT NULL,
    category VARCHAR(50) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    expense_date DATE NOT NULL,
    description TEXT NOT NULL,
    receipt_reference VARCHAR(100),

    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (coordinator_id)
    REFERENCES coordinators(id)
    ON DELETE CASCADE,

    FOREIGN KEY (event_id)
    REFERENCES events(id)
    ON DELETE CASCADE
);

CREATE TABLE schedule_changes
(
    id INT AUTO_INCREMENT PRIMARY KEY,
    coordinator_id INT NOT NULL,
    event_id INT NOT NULL,
    new_date DATE NOT NULL,
    new_time TIME NOT NULL,
    new_venue VARCHAR(150) NOT NULL,
    reason VARCHAR(1000) NOT NULL,

    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (coordinator_id)
    REFERENCES coordinators(id)
    ON DELETE CASCADE,

    FOREIGN KEY (event_id)
    REFERENCES events(id)
    ON DELETE CASCADE
);

CREATE TABLE volunteers
(
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    student_id VARCHAR(20) NOT NULL UNIQUE,
    skills VARCHAR(500),
    phone VARCHAR(20),
    is_available TINYINT(1) DEFAULT 1
);

CREATE TABLE volunteer_assignments
(
    id INT AUTO_INCREMENT PRIMARY KEY,
    coordinator_id INT NOT NULL,
    event_id INT NOT NULL,
    volunteer_id INT NOT NULL,
    assignment_date DATE NOT NULL,
    responsibility VARCHAR(100) NOT NULL,
    notes VARCHAR(1000),

    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (coordinator_id)
    REFERENCES coordinators(id)
    ON DELETE CASCADE,

    FOREIGN KEY (event_id)
    REFERENCES events(id)
    ON DELETE CASCADE,

    FOREIGN KEY (volunteer_id)
    REFERENCES volunteers(id)
    ON DELETE CASCADE
);

-- Sample volunteers

INSERT INTO volunteers
(full_name, student_id, skills, phone)
VALUES
('Rahim Ahmed', '23-XXXXX-1', 'Event Management', '017XXXXXXXX'),
('Nusrat Jahan', '23-XXXXX-2', 'Guest Assistance', '018XXXXXXXX'),
('Tanvir Hasan', '23-XXXXX-3', 'Technical Support', '019XXXXXXXX');
