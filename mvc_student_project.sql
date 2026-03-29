DROP DATABASE IF EXISTS mvc_student_project;
CREATE DATABASE mvc_student_project;
USE mvc_student_project;

CREATE TABLE predmeti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    naziv VARCHAR(100) NOT NULL
);

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    predmet_id INT NOT NULL,
    CONSTRAINT fk_students_predmeti
        FOREIGN KEY (predmet_id) REFERENCES predmeti(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

INSERT INTO predmeti (naziv) VALUES
('Matematika'),
('Fizika'),
('Informatika'),
('Engleski jezik'),
('Historija'),
('Geografija');

INSERT INTO students (name, email, predmet_id) VALUES
('Ahmed Ahmic', 'ahmed@example.com', 1),
('Lejla Komic', 'lejla@example.com', 3),
('Tarik Music', 'tarik@example.com', 4);
