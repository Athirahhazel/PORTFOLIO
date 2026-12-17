-- AMARAN: fail ini memadam jadual lama. Gunakan untuk pemasangan baru sahaja.
CREATE DATABASE IF NOT EXISTS portfolio CHARACTER SET utf8mb4;
USE portfolio;
DROP TABLE IF EXISTS admin, profile, skills, projects, videos, designs, certificates;
CREATE TABLE admin(id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE, password VARCHAR(255));
CREATE TABLE profile(id INT PRIMARY KEY, name VARCHAR(120), title VARCHAR(160), title_en VARCHAR(160), about TEXT, about_en TEXT, email VARCHAR(120), phone VARCHAR(40), location VARCHAR(120), photo VARCHAR(100), cv VARCHAR(100));
CREATE TABLE skills(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80));
CREATE TABLE projects(id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(150), title_en VARCHAR(150), description TEXT, description_en TEXT, url VARCHAR(255), private_info TEXT, image VARCHAR(100), sort INT DEFAULT 0);
CREATE TABLE videos(id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(150), title_en VARCHAR(150), description TEXT, description_en TEXT, file VARCHAR(100));
CREATE TABLE designs(id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(150), file VARCHAR(100));
CREATE TABLE certificates(id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(150), issuer VARCHAR(150), year VARCHAR(10), file VARCHAR(100));

INSERT INTO profile VALUES(1,'NUR ATHIRAH BINTI OSMAN',
 'Pembangun Web | Pencipta Video AI | Pengajar Kanak-kanak','Web Developer | AI Video Creator | Children''s Tutor',
 'Saya suka membina website dan menghasilkan video AI. Saya juga suka mengajar kanak-kanak dan sentiasa teruja untuk meneroka perkara baharu.',
 'I love building websites and creating AI videos. I also enjoy teaching children, and I am always excited to explore something new.',
 'nur.irahh@gmail.com','','Pahang, Malaysia',NULL,NULL);
INSERT INTO skills(name) VALUES('PHP'),('MySQL'),('HTML & CSS'),('JavaScript'),('Video AI'),('Mengajar / Teaching');

INSERT INTO projects(title,title_en,description,description_en,url,private_info,sort) VALUES
('Sistem Tempahan Kenderaan','Vehicle Booking System','Tempahan kenderaan oleh staf dengan panel admin untuk kelulusan dan pengurusan.','Staff vehicle bookings with an admin panel for approval and management.','https://marapahang.free.je/v1/','Admin: admin / mara123\nPengguna / User: Nombor Gaji / mara123',1),
('Sistem Tempahan Bilik','Room Booking System','Tempahan bilik mesyuarat dan kemudahan dengan pengurusan oleh admin.','Meeting room and facility bookings managed by an admin.','https://marapahang.free.je/v2/','Admin: adm001 / mara123\nPengguna / User: Nombor Gaji / mara123',2),
('Sistem Bilik Fail','File Room System','Pengurusan rekod dan fail secara digital.','Digital management of records and files.','https://marapahang.free.je/v3/','Admin: admin / mara123\nPengguna / User: Nombor Gaji / mara123',3),
('Sistem PUSMA','PUSMA System','Sistem untuk staf PUSMA.','A system for PUSMA staff.','https://marapahang.free.je/v4/','Admin: admin / mara123\nPengguna / User: Nombor Gaji Staf PUSMA / mara123',4),
('Sistem Penyewa','Tenant System','Pengurusan penyewa dan pemantauan oleh PMD.','Tenant management and monitoring by PMD.','https://marapahang.free.je/v5','Admin: admin / mara123\nPMD: pmd / mara123',5);
