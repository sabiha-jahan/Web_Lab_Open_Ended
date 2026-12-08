-- Student Event Management System (CSE 3120) -- import this file in phpMyAdmin
CREATE DATABASE IF NOT EXISTS event_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE event_management;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(120) NOT NULL,
  email      VARCHAR(150) NOT NULL UNIQUE,
  phone      VARCHAR(30)  NULL,
  student_no VARCHAR(40)  NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  role       ENUM('admin','student') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE events (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(180) NOT NULL,
  category_id INT NOT NULL,
  description TEXT NOT NULL,
  event_date  DATE NOT NULL,
  start_time  TIME NOT NULL,
  end_time    TIME NULL,
  location    VARCHAR(180) NOT NULL,
  capacity    INT NULL,
  status      ENUM('draft','published') NOT NULL DEFAULT 'published',
  created_by  INT NULL,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_event_category FOREIGN KEY (category_id) REFERENCES categories(id),
  CONSTRAINT fk_event_creator  FOREIGN KEY (created_by)  REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_event_date_status (event_date, status)
) ENGINE=InnoDB;

CREATE TABLE registrations (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  event_id      INT NOT NULL,
  student_id    INT NOT NULL,
  status        ENUM('registered','cancelled') NOT NULL DEFAULT 'registered',
  registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_event_student (event_id, student_id),
  CONSTRAINT fk_reg_event   FOREIGN KEY (event_id)   REFERENCES events(id) ON DELETE CASCADE,
  CONSTRAINT fk_reg_student FOREIGN KEY (student_id) REFERENCES users(id)  ON DELETE CASCADE,
  INDEX idx_reg_status (status)
) ENGINE=InnoDB;

-- ---------- Seed data ----------
INSERT INTO categories(name) VALUES ('Workshop'),('Seminar'),('Cultural'),('Sports'),('Competition'),('Career'),('Social'),('Other');

-- Demo accounts. Password for ALL demo accounts: admin123  (change it for real use)
INSERT INTO users(name,email,student_no,password,role) VALUES
('Campus Administrator','admin@ulab.edu.bd',NULL,'$2y$12$y520awUxzfTEes5l3Zg3z.1e2mtdxSmT0wf5y4hvggpZNob6CwSWG','admin'),
('Nusrat Jahan','nusrat@student.ulab.edu.bd','221014001','$2y$12$y520awUxzfTEes5l3Zg3z.1e2mtdxSmT0wf5y4hvggpZNob6CwSWG','student'),
('Tanvir Ahmed','tanvir@student.ulab.edu.bd','221014002','$2y$12$y520awUxzfTEes5l3Zg3z.1e2mtdxSmT0wf5y4hvggpZNob6CwSWG','student'),
('Mehzabin Rahman','mehzabin@student.ulab.edu.bd','221014003','$2y$12$y520awUxzfTEes5l3Zg3z.1e2mtdxSmT0wf5y4hvggpZNob6CwSWG','student');

-- Dates are relative to today so the demo events are always upcoming
INSERT INTO events(title,category_id,description,event_date,start_time,end_time,location,capacity,status,created_by) VALUES
('Campus Innovation & Tech Fest',5,'A full day of student projects, live demos and coding challenges. Meet fellow builders, pitch your idea to a panel of faculty and win prizes.',DATE_ADD(CURDATE(),INTERVAL 12 DAY),'10:00:00','16:00:00','University Auditorium',180,'published',1),
('Creative Minds: Design Workshop',1,'A hands-on workshop on visual communication and design thinking. Bring a laptop and learn by building a poster from scratch.',DATE_ADD(CURDATE(),INTERVAL 18 DAY),'11:00:00','14:00:00','Room 402, Academic Building',3,'published',1),
('Winter Cultural Evening',3,'Music, dance and drama performed by students. Bring your friends for an evening of campus talent.',DATE_ADD(CURDATE(),INTERVAL 26 DAY),'17:00:00','20:00:00','Open Ground',250,'published',1),
('Career Launchpad: Industry Talk',6,'Guest speakers from the software industry share career advice, internship openings and CV tips for final-year students.',DATE_ADD(CURDATE(),INTERVAL 33 DAY),'13:00:00','15:00:00','Multipurpose Hall',120,'published',1),
('Inter-Department Football Cup',4,'Knockout football tournament between departments. Teams register through their department captains.',DATE_ADD(CURDATE(),INTERVAL 40 DAY),'15:00:00','18:00:00','University Playground',NULL,'published',1),
('Research Writing Seminar (Draft)',2,'Introductory seminar on academic writing and referencing. Details will be announced soon.',DATE_ADD(CURDATE(),INTERVAL 50 DAY),'12:00:00','13:30:00','Room 210',60,'draft',1);

INSERT INTO registrations(event_id,student_id,status) VALUES
(1,2,'registered'),(1,3,'registered'),(2,2,'registered'),(2,3,'registered'),(2,4,'registered'),(3,4,'registered'),(4,3,'cancelled');
