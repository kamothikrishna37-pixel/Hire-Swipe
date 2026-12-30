SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS hireswipe_app CHARACTER SET utf8mb4;
USE hireswipe_app;
CREATE TABLE IF NOT EXISTS users(id INT AUTO_INCREMENT PRIMARY KEY, role ENUM('candidate','employer') NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE, phone VARCHAR(30) NOT NULL, password_hash VARCHAR(255) NOT NULL,
 prefs TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS profiles(user_id INT PRIMARY KEY, name VARCHAR(120), age VARCHAR(3), location VARCHAR(190),
 nationality VARCHAR(80), about TEXT, qualifications TEXT, experience TEXT, company VARCHAR(150),
 industry VARCHAR(120), position VARCHAR(120), employment_type VARCHAR(20), salary VARCHAR(60),
 job_details TEXT, resume VARCHAR(80), photo VARCHAR(80), complete TINYINT NOT NULL DEFAULT 0,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS jobs(id INT AUTO_INCREMENT PRIMARY KEY, employer_id INT NOT NULL, title VARCHAR(150) NOT NULL, description TEXT,
 company VARCHAR(150) NOT NULL, employment_type VARCHAR(20) NOT NULL, experience VARCHAR(80) NOT NULL,
 salary VARCHAR(60) NOT NULL, location VARCHAR(190) NOT NULL, job_type VARCHAR(80) NOT NULL,
 workplace VARCHAR(20) NOT NULL, status ENUM('open','closed') NOT NULL DEFAULT 'open',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX(status,created_at),
 FOREIGN KEY(employer_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS applications(id INT AUTO_INCREMENT PRIMARY KEY, job_id INT NOT NULL, user_id INT NOT NULL,
 status ENUM('applied','shortlisted','interview','rejected','hired') NOT NULL DEFAULT 'applied',
 meeting_link VARCHAR(255), interview_at DATETIME, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, UNIQUE(job_id,user_id),
 FOREIGN KEY(job_id) REFERENCES jobs(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS saved_jobs(user_id INT, job_id INT, PRIMARY KEY(user_id,job_id),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(job_id) REFERENCES jobs(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS swipes(employer_id INT, candidate_id INT, liked TINYINT NOT NULL, PRIMARY KEY(employer_id,candidate_id),
 FOREIGN KEY(employer_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(candidate_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS notifications(id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, title VARCHAR(255) NOT NULL,
 is_read TINYINT NOT NULL DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS password_resets(user_id INT PRIMARY KEY, token_hash CHAR(64) NOT NULL, expires_at DATETIME NOT NULL,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS messages(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, email VARCHAR(190) NOT NULL, body TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Demo data (password Demo@12345). Delete these accounts before going live.
INSERT IGNORE INTO users(id,role,email,phone,password_hash) VALUES(1,'employer','employer@demo.test','9000000001','$2y$10$FRhdbVI4/GwDq7/nGdfwXeiiWpr3qu4G25lQv0H/8.5ZJBMxngRKa'),(2,'candidate','candidate@demo.test','9000000002','$2y$10$FRhdbVI4/GwDq7/nGdfwXeiiWpr3qu4G25lQv0H/8.5ZJBMxngRKa');
INSERT IGNORE INTO profiles(user_id,name,company,location,industry,position,complete) VALUES(1,'Demo Employer','Acme Studio','Ahmedabad','Software','HR Manager',1);
INSERT IGNORE INTO profiles(user_id,name,age,location,nationality,about,qualifications,experience,salary,employment_type,complete) VALUES(2,'Demo Candidate','24','Ahmedabad','Indian','Web developer','BCA','1 year','25,000 a month','Full time',1);
INSERT IGNORE INTO jobs(id,employer_id,title,description,company,employment_type,experience,salary,location,job_type,workplace) VALUES
(1,1,'PHP Developer','Build and maintain web applications.','Acme Studio','Full time','1 year','30,000 a month','Ahmedabad','Software','Hybrid'),
(2,1,'UI Designer','Design screens for web and mobile.','Acme Studio','Half time','Fresher','18,000 a month','Surat','Design','Remote');
