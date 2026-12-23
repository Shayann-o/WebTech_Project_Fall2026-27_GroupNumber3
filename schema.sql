
-- ============================================================
-- CLUBKIT: SINGLE RELATIONAL DATABASE
-- All four portals use this one database: clubkit
-- MariaDB / MySQL (InnoDB, utf8mb4)
-- ============================================================

CREATE DATABASE IF NOT EXISTS clubkit
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE clubkit;

-- ============================================================
-- 1. SHARED CLUB TABLE
-- ============================================================

CREATE TABLE clubs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    club_name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Values used by the current frontend dropdowns.
INSERT IGNORE INTO clubs (club_name) VALUES
('Programming Club'),
('Robotics Club'),
('Business Club'),
('Cultural Club'),
('Photography Club'),
('Debate Club'),
('Debating Club'),
('Sports Club');

-- ============================================================
-- 2. EVENT COORDINATOR TABLES
-- ============================================================

CREATE TABLE coordinators (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(50) NOT NULL,
    student_id VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    department VARCHAR(50) NOT NULL,
    club_name VARCHAR(100) NOT NULL,
    position VARCHAR(80) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    account_status ENUM('Pending', 'Active', 'Deactivated') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_coordinators_club
        FOREIGN KEY (club_name) REFERENCES clubs(club_name)
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 3. CLUB EXECUTIVE TABLES
-- ============================================================

-- Original executives table and its column names are retained.
-- club is widened from VARCHAR(50) to VARCHAR(100) so it can
-- reference clubs.club_name without truncating club names.
CREATE TABLE executives (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullName VARCHAR(100) NOT NULL,
    studentId VARCHAR(30) NOT NULL UNIQUE,
    clubMemberId VARCHAR(30) DEFAULT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    department VARCHAR(50) NOT NULL,
    semester INT NOT NULL,
    club VARCHAR(100) NOT NULL,
    currentRole VARCHAR(50) NOT NULL,
    applyingRole VARCHAR(50) NOT NULL,
    statement TEXT NOT NULL,
    password VARCHAR(255) NOT NULL,
    account_status ENUM('Pending', 'Active', 'Deactivated') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_executives_club
        FOREIGN KEY (club) REFERENCES clubs(club_name)
        ON UPDATE CASCADE
) ENGINE=InnoDB;


-- A single shared events table is used by coordinators, executives,
-- and member feedback. Exactly one creator (coordinator or executive)
-- should be populated for each event.
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    coordinator_id INT NULL,
    event_name VARCHAR(150) NOT NULL,
    event_type VARCHAR(50) NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    venue VARCHAR(150) NOT NULL,
    participant_limit INT NOT NULL DEFAULT 0,
    guest_details VARCHAR(500),
    description TEXT,

    executive_id INT NULL,
    status ENUM('Pending Approval', 'Scheduled', 'Rejected', 'Cancelled', 'Completed') NOT NULL DEFAULT 'Scheduled',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_events_coordinator
        FOREIGN KEY (coordinator_id) REFERENCES coordinators(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_events_executive
        FOREIGN KEY (executive_id) REFERENCES executives(id)
        ON DELETE CASCADE,

    CONSTRAINT chk_events_single_creator
        CHECK (
            (coordinator_id IS NOT NULL AND executive_id IS NULL)
            OR
            (coordinator_id IS NULL AND executive_id IS NOT NULL)
        )
) ENGINE=InnoDB;

CREATE TABLE expense_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    coordinator_id INT NOT NULL,
    event_id INT NOT NULL,
    category VARCHAR(50) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    expense_date DATE NOT NULL,
    description TEXT NOT NULL,
    receipt_reference VARCHAR(100),
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (coordinator_id) REFERENCES coordinators(id)
        ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE schedule_changes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    coordinator_id INT NOT NULL,
    event_id INT NOT NULL,
    new_date DATE NOT NULL,
    new_time TIME NOT NULL,
    new_venue VARCHAR(150) NOT NULL,
    reason VARCHAR(1000) NOT NULL,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (coordinator_id) REFERENCES coordinators(id)
        ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE volunteers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    student_id VARCHAR(20) NOT NULL UNIQUE,
    skills VARCHAR(500),
    phone VARCHAR(20),
    is_available TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE volunteer_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    coordinator_id INT NOT NULL,
    event_id INT NOT NULL,
    volunteer_id INT NOT NULL,
    assignment_date DATE NOT NULL,
    responsibility VARCHAR(100) NOT NULL,
    notes VARCHAR(1000),
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (coordinator_id) REFERENCES coordinators(id)
        ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id)
        ON DELETE CASCADE,
    FOREIGN KEY (volunteer_id) REFERENCES volunteers(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 4. TREASURER TABLES
-- ============================================================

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
    account_status ENUM('Pending', 'Active', 'Deactivated') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (club_id) REFERENCES clubs(id)
) ENGINE=InnoDB;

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
) ENGINE=InnoDB;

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
) ENGINE=InnoDB;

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
) ENGINE=InnoDB;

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
) ENGINE=InnoDB;

-- ============================================================
-- 5. MEMBER TABLES
-- ============================================================

-- The current Member registration page has no full-name or password
-- fields, although the portal has profile and login pages. Those two
-- fields must be added to registration for secure account creation.
CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    student_id VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    department VARCHAR(50) NOT NULL,
    semester VARCHAR(30) NOT NULL,
    club_id INT NULL,
    areas_of_interest TEXT,
    registration_reason TEXT,
    password_hash VARCHAR(255) NOT NULL,
    account_status ENUM('Pending', 'Active', 'Deactivated') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (club_id) REFERENCES clubs(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE club_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    club_id INT NOT NULL,
    skills VARCHAR(500) NOT NULL,
    preferred_position VARCHAR(50) NOT NULL,
    other_clubs TEXT NOT NULL,
    previous_experience TEXT,
    terms_accepted BOOLEAN NOT NULL DEFAULT TRUE,
    status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (member_id) REFERENCES members(id)
        ON DELETE CASCADE,
    FOREIGN KEY (club_id) REFERENCES clubs(id),
    UNIQUE (member_id, club_id)
) ENGINE=InnoDB;

-- A member can belong to more than one club. This table also supports
-- the Executive page's active-member list and role-change feature.
CREATE TABLE club_memberships (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    club_id INT NOT NULL,
    club_member_id VARCHAR(30) NOT NULL UNIQUE,
    `current_role` VARCHAR(50) NOT NULL DEFAULT 'General Member',
    status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (member_id) REFERENCES members(id)
        ON DELETE CASCADE,
    FOREIGN KEY (club_id) REFERENCES clubs(id),
    UNIQUE (member_id, club_id)
) ENGINE=InnoDB;

-- Link the existing Treasurer and Executive member identifiers to
-- the shared club membership records. These constraints are added here
-- because club_memberships is created after the original role tables.
ALTER TABLE treasurers
    ADD CONSTRAINT fk_treasurers_membership
    FOREIGN KEY (member_id) REFERENCES club_memberships(club_member_id)
    ON UPDATE CASCADE;

ALTER TABLE executives
    ADD CONSTRAINT fk_executives_membership
    FOREIGN KEY (clubMemberId) REFERENCES club_memberships(club_member_id)
    ON UPDATE CASCADE;

CREATE TABLE member_schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL UNIQUE,
    class_days VARCHAR(100) NOT NULL,
    class_time VARCHAR(50) NOT NULL,
    available_time VARCHAR(50) NOT NULL,
    has_part_time_job BOOLEAN NOT NULL,
    job_details TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (member_id) REFERENCES members(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE member_schedule_days (
    schedule_id INT NOT NULL,
    available_day ENUM(
        'Saturday', 'Sunday', 'Monday', 'Tuesday',
        'Wednesday', 'Thursday', 'Friday'
    ) NOT NULL,

    PRIMARY KEY (schedule_id, available_day),
    FOREIGN KEY (schedule_id) REFERENCES member_schedules(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE event_feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    event_id INT NOT NULL,
    experience_rating TINYINT NOT NULL,
    organization_rating TINYINT NOT NULL,
    suggestions TEXT NOT NULL,
    attend_again ENUM('Yes', 'No', 'Maybe') NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (member_id) REFERENCES members(id)
        ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id)
        ON DELETE CASCADE,
    UNIQUE (member_id, event_id),
    CHECK (experience_rating BETWEEN 1 AND 5),
    CHECK (organization_rating BETWEEN 1 AND 5)
) ENGINE=InnoDB;

CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    executive_id INT NOT NULL,
    audience ENUM(
        'All Members',
        'Volunteers Only',
        'Senior Members (President, VP, GS)'
    ) NOT NULL,
    title VARCHAR(150) NOT NULL,
    body TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (executive_id) REFERENCES executives(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;


-- Supports the Executive portal's event volunteer allocation and
-- active-member role management. member_id points to a real member.
CREATE TABLE executive_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    executive_id INT NOT NULL,
    event_id INT NOT NULL,
    member_id INT NOT NULL,
    duty VARCHAR(100) NOT NULL,
    status ENUM('Assigned', 'Removed', 'Completed') NOT NULL DEFAULT 'Assigned',
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (executive_id) REFERENCES executives(id)
        ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id)
        ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE budget_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    requester_id INT NOT NULL,
    requester_role ENUM('Coordinator', 'Executive') NOT NULL,
    club_id INT NOT NULL,
    event_id INT NULL,
    title VARCHAR(150) NOT NULL,
    category VARCHAR(60) NOT NULL,
    requested_amount DECIMAL(12,2) NOT NULL,
    approved_amount DECIMAL(12,2) NULL,
    description TEXT NOT NULL,
    status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
    reviewed_by INT NULL,
    reviewed_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_budget_requests_club
        FOREIGN KEY (club_id) REFERENCES clubs(id),
    CONSTRAINT fk_budget_requests_event
        FOREIGN KEY (event_id) REFERENCES events(id)
        ON DELETE SET NULL,
    CONSTRAINT fk_budget_requests_reviewer
        FOREIGN KEY (reviewed_by) REFERENCES treasurers(id),
    CHECK (requested_amount > 0),
    CHECK (approved_amount IS NULL OR approved_amount > 0)
) ENGINE=InnoDB;


-- ============================================================
-- 6. SAMPLE DATA FOR VOLUNTEERS AND TEST ACCOUNTS
-- ============================================================

INSERT IGNORE INTO volunteers (full_name, student_id, skills, phone, is_available) VALUES
('Rahim Ahmed', '23-XXXXX-1', 'Event Management, Registration', '017XXXXXXXX', 1),
('Nusrat Jahan', '23-XXXXX-2', 'Guest Assistance, Communication', '018XXXXXXXX', 1),
('Tanvir Hasan', '23-XXXXX-3', 'Technical Support, Event Setup', '019XXXXXXXX', 1);

INSERT IGNORE INTO members
(id, full_name, student_id, email, phone, department, semester, club_id, areas_of_interest, registration_reason, password_hash, account_status)
VALUES
(1, 'Arif Chowdhury', '22-47123-1', 'member@clubkit.edu', '01711112222', 'CSE', '6th Semester', 1, 'Competitive Programming, Web Development', 'Improve coding and teamwork skills', '$2y$10$TLpZ3ULTMwxCTepuDrZ8LundycUKdhBLBFRaa8mRlWEn3GeMTh1Tm', 'Active'),
(2, 'Sumaiya Akter', '23-50981-2', 'sumaiya@clubkit.edu', '01811112222', 'BBA', '4th Semester', 1, 'Event Management, Public Speaking', 'Participate in club workshops and events', '$2y$10$TLpZ3ULTMwxCTepuDrZ8LundycUKdhBLBFRaa8mRlWEn3GeMTh1Tm', 'Active');

INSERT IGNORE INTO club_memberships
(member_id, club_id, club_member_id, `current_role`, status)
VALUES
(1, 1, 'CM-1001', 'Executive', 'Active'),
(2, 1, 'CM-1002', 'General Member', 'Active');

INSERT IGNORE INTO treasurers
(student_id, member_id, name, email, club_id, current_position, experience, statement, password, account_status)
VALUES
('21-12345-1', NULL, 'Club Treasurer', 'treasurer@clubkit.edu', 1, 'Member', 'Managed departmental event budgets', 'Committed to maintaining transparent and accurate club financial records.', '$2y$10$FNCdI6SC8U5.mk3AE4Lfu.EcDp/LNckdxm421PNmX7HigjKKpA/hq', 'Active');

INSERT IGNORE INTO executives
(fullName, studentId, clubMemberId, email, phone, department, semester, club, currentRole, applyingRole, statement, password, account_status)
VALUES
('Arif Chowdhury', '22-47123-1', 'CM-1001', 'executive@clubkit.edu', '01711112222', 'CSE', 6, 'Programming Club', 'executive', 'president', 'Dedicated to leading club workshops, hackathons, and student collaboration.', '$2y$10$qo4tSAlrB33omuLtz763EuiKgpF2FBpoMH4WM6NjsuanTrHoAgWY6', 'Active');

INSERT IGNORE INTO coordinators
(full_name, student_id, email, phone, department, club_name, position, password_hash, account_status)
VALUES
('Rafiq Hasan', '22-48123-1', 'coordinator@clubkit.edu', '01911112222', 'CSE', 'Programming Club', 'Event Coordinator', '$2y$10$JTICMUBIxacTEaQXh1hmNugmDM04WZdp0D47XCHOKt1N2iuUPA5AS', 'Active');

-- ============================================================
-- END OF CLUBKIT DATABASE
-- ============================================================
