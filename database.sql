CREATE DATABASE IF NOT EXISTS hospital_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hospital_booking;

CREATE TABLE IF NOT EXISTS patients (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(30) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  phone CHAR(10) NOT NULL,
  dob DATE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admin_users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS doctors (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  specialty VARCHAR(80) NOT NULL,
  qualification VARCHAR(150) NOT NULL,
  bio VARCHAR(500) NOT NULL DEFAULT '',
  active TINYINT(1) NOT NULL DEFAULT 1,
  UNIQUE KEY uq_doctor_identity (name, specialty)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS appointments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  patient_id BIGINT UNSIGNED NOT NULL,
  doctor_id INT UNSIGNED NOT NULL,
  appointment_date DATE NOT NULL,
  appointment_time TIME NOT NULL,
  reason VARCHAR(500) NOT NULL DEFAULT '',
  status ENUM('booked','cancelled','completed') NOT NULL DEFAULT 'booked',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  active_slot VARCHAR(32) GENERATED ALWAYS AS (IF(status='booked', CONCAT(appointment_date, ' ', appointment_time), NULL)) STORED,
  CONSTRAINT fk_appointment_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
  CONSTRAINT fk_appointment_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id),
  UNIQUE KEY uq_doctor_slot (doctor_id, active_slot),
  INDEX idx_patient_schedule (patient_id, appointment_date)
) ENGINE=InnoDB;

INSERT INTO doctors (name,specialty,qualification,bio) VALUES
('Dr. Ananya Rao','Cardiology','MD, DM Cardiology','Heart health, preventive cardiology and routine cardiac consultations.'),
('Dr. Arjun Mehta','Dermatology','MBBS, MD Dermatology','Skin, hair and nail conditions with evidence-based treatment plans.'),
('Dr. Maya Nair','General Medicine','MBBS, MD Internal Medicine','Primary care, general health concerns and ongoing wellness.'),
('Dr. Kabir Shah','Orthopedics','MBBS, MS Orthopedics','Joint, bone and sports injury assessment and care.'),
('Dr. Leena Joseph','Pediatrics','MBBS, MD Pediatrics','Preventive and general medical care for children and adolescents.'),
('Dr. Rohan Iyer','Ophthalmology','MBBS, MS Ophthalmology','Eye examinations, vision concerns and general eye care.')
ON DUPLICATE KEY UPDATE name=VALUES(name);
