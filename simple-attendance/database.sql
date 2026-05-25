CREATE DATABASE IF NOT EXISTS simple_attendance_db;
USE simple_attendance_db;

CREATE TABLE IF NOT EXISTS attendance (
    id        INT(11)      NOT NULL AUTO_INCREMENT,
    name      VARCHAR(100) NOT NULL,
    date      DATE         NOT NULL,
    time_in   TIME         NOT NULL,
    time_out  TIME         DEFAULT NULL,
    status    VARCHAR(20)  NOT NULL DEFAULT 'Present',
    created_at TIMESTAMP   DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

INSERT INTO attendance (name, date, time_in, time_out, status) VALUES
('Juan dela Cruz',  '2026-05-25', '08:00:00', '17:00:00', 'Present'),
('Maria Santos',    '2026-05-25', '08:50:00', '17:00:00', 'Late'),
('Pedro Reyes',     '2026-05-25', '08:05:00', '17:00:00', 'Present'),
('Ana Gonzales',    '2026-05-25', NULL,        NULL,       'Absent'),
('Carlos Bautista', '2026-05-25', '08:00:00', NULL,        'Present');
