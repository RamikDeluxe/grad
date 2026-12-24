-- Создание БД
CREATE DATABASE IF NOT EXISTS ramik CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ramik;

-- Пользователи (для авторизации/регистрации)
CREATE TABLE users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL UNIQUE,
    email    VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Врачи
CREATE TABLE doctors (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    specialty  VARCHAR(100) NOT NULL,
    phone      VARCHAR(20)  NOT NULL
) ENGINE=InnoDB;

-- Пациенты
CREATE TABLE patients (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone     VARCHAR(20)  NOT NULL,
    address   VARCHAR(200) NOT NULL
) ENGINE=InnoDB;

-- Записи на приём (связь врачей и пациентов)
CREATE TABLE appointments (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    doctor_id  INT NOT NULL,
    patient_id INT NOT NULL,
    visit_date DATE NOT NULL,
    diagnosis  VARCHAR(200) NOT NULL,
    FOREIGN KEY (doctor_id)  REFERENCES doctors(id)  ON DELETE CASCADE,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5 записей в каждую таблицу
INSERT INTO users (username, email, password) VALUES
('admin',   'admin@mail.ru',  '123'),
('doctor',  'doc@mail.ru',    '123'),
('nurse',   'nurse@mail.ru',  '123'),
('ivan',    'ivan@mail.ru',   '123'),
('olga',    'olga@mail.ru',   '123');

INSERT INTO doctors (full_name, specialty, phone) VALUES
('Иванов Иван Иванович',     'Терапевт',      '+79160000001'),
('Петрова Анна Сергеевна',   'Хирург',        '+79160000002'),
('Сидоров Олег Петрович',    'Кардиолог',     '+79160000003'),
('Кузнецова Мария Ивановна', 'Педиатр',       '+79160000004'),
('Смирнов Дмитрий Олегович', 'Невролог',      '+79160000005');

INSERT INTO patients (full_name, phone, address) VALUES
('Алексеев Алексей Алексеевич', '+79161111111', 'ул. Ленина, 1'),
('Борисова Ольга Ивановна',     '+79161111112', 'ул. Мира, 5'),
('Васильев Василий Петрович',   '+79161111113', 'ул. Победы, 10'),
('Громова Екатерина Олеговна',  '+79161111114', 'ул. Советская, 3'),
('Дмитриев Дмитрий Дмитриевич', '+79161111115', 'ул. Гагарина, 7');

INSERT INTO appointments (doctor_id, patient_id, visit_date, diagnosis) VALUES
(1, 1, '2024-05-01', 'ОРВИ'),
(2, 2, '2024-05-02', 'Ушиб'),
(3, 3, '2024-05-03', 'Аритмия'),
(4, 4, '2024-05-04', 'Простуда'),
(5, 5, '2024-05-05', 'Мигрень');