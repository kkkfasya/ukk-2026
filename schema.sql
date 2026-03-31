CREATE DATABASE IF NOT EXISTS ukk;
USE ukk;

CREATE TABLE IF NOT EXISTS admin (
    username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS student (
    nisn INT(10) PRIMARY KEY,
    class VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS category (
    id_category INT AUTO_INCREMENT PRIMARY KEY,
    category_description VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS input_aspirasi (
    id_report INT AUTO_INCREMENT PRIMARY KEY,
    nisn INT(10) NOT NULL,
    id_category INT NOT NULL,
    location VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (nisn) REFERENCES student(nisn) ON DELETE CASCADE,
    FOREIGN KEY (id_category) REFERENCES category(id_category) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS aspirasi (
    id_aspiration INT AUTO_INCREMENT PRIMARY KEY,
    id_report INT NOT NULL,
    status ENUM('Menunggu', 'Proses', 'Selesai') DEFAULT 'Menunggu',
    id_category INT NOT NULL,
    feedback VARCHAR(500),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_report) REFERENCES input_aspirasi(id_report) ON DELETE CASCADE,
    FOREIGN KEY (id_category) REFERENCES category(id_category) ON DELETE CASCADE
);

-- bikin admin default (password: admin123)
-- ini adalah hash dari: password_hash('admin123', PASSWORD_BCRYPT)
INSERT IGNORE INTO admin (username, password) VALUES ('admin', '$2y$10$dNr2xrvk59qIKIFQU.YCOucTKFNdLR.RWxDuJu/JdEhftGuIcNum6');


-- Kategori default
INSERT IGNORE INTO category (id_category, category_description) VALUES 
(1, 'Fasilitas'),
(2, 'Pengajaran'),
(3, 'Aktivitas Murid'),
(4, 'Lainnya');
