-- Database structure for CompSem'26
CREATE DATABASE IF NOT EXISTS compsem26_db;
USE compsem26_db;

-- Admin Table
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'event_admin') NOT NULL DEFAULT 'event_admin',
    event_access VARCHAR(100) DEFAULT NULL -- NULL for super_admin, event ID for event_admin
);

-- Events Table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(100) NOT NULL,
    category ENUM('technical', 'nontechnical') NOT NULL,
    event_type ENUM('group', 'individual') NOT NULL,
    venue VARCHAR(100) NOT NULL,
    event_date DATE NOT NULL,
    description TEXT,
    image_url VARCHAR(255)
);

-- Registration Table
CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    college VARCHAR(100) NOT NULL,
    dept VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    team_members TEXT, -- JSON or comma separated names
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

-- Insert Default Admin (Password: admin123)
-- In a real app, use password_hash('admin123', PASSWORD_BCRYPT)
INSERT INTO admin (username, password, role, event_access) VALUES ('admin', '$2y$10$tZu7NOsZ0hsDHBQko4IKk.wgHut7sKybAxvz6Btf1Fxfo5UGGAW7O', 'super_admin', NULL);

-- Insert Sample Technical Events
INSERT INTO events (event_name, category, event_type, venue, event_date, description) VALUES
('Technical Connection', 'technical', 'group', 'Phoenix`99 Hall', '2025-03-03', 'Connect the technical terms.'),
('Technical Quiz', 'technical', 'group', 'Phoenix`99 Hall', '2025-03-04', 'Test your technical knowledge.'),
('Web Development', 'technical', 'individual', 'Phoenix`99 Hall', '2025-03-05', 'Create stunning web pages.'),
('Poster Design', 'technical', 'individual', 'Phoenix`99 Hall', '2025-03-06', 'Design creative posters.'),
('Aptitude', 'technical', 'individual', 'Phoenix`99 Hall', '2025-03-07', 'Crack the aptitude test.'),
('Coding Challenge', 'technical', 'individual', 'Phoenix`99 Hall', '2025-03-10', 'Solve coding problems.'),
('Paper Presentation', 'technical', 'individual', 'Phoenix`99 Hall', '2025-03-11', 'Present your research paper.'),
('Chess', 'technical', 'individual', 'Phoenix`99 Hall', '2025-03-12', 'Mind game challenge.');

-- Insert Sample Non-Technical Events
INSERT INTO events (event_name, category, event_type, venue, event_date, description) VALUES
('Essay Writing', 'nontechnical', 'individual', 'Main Block', '2025-03-03', 'Write an essay on topic.'),
('Speech Competition', 'nontechnical', 'individual', 'Main Block', '2025-03-04', 'Speak your mind.'),
('Drawing', 'nontechnical', 'individual', 'Main Block', '2025-03-05', 'Draw your imagination.'),
('Photography', 'nontechnical', 'individual', 'Main Block', '2025-03-06', 'Capture the moment.'),
('Meme Creation', 'nontechnical', 'individual', 'Main Block', '2025-03-07', 'Create funny memes.'),
('Debate', 'nontechnical', 'individual', 'Main Block', '2025-03-10', 'Debate on current issues.'),
('Cook Without Fire', 'nontechnical', 'group', 'Main Block', '2025-03-11', 'Cook delicious food without fire.'),
('Short Film', 'nontechnical', 'group', 'Main Block', '2025-03-12', 'Create a short film.');
