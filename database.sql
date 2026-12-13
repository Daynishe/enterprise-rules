CREATE DATABASE IF NOT EXISTS enterprise_rules
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE enterprise_rules;

CREATE TABLE users (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'employee'
);

CREATE TABLE categories (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL UNIQUE
);

CREATE TABLE rules (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    CONSTRAINT fk_rules_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

INSERT INTO categories (name) VALUES
('Безопасность'),
('IT'),
('HR'),
('Внутренние процессы');

INSERT INTO rules (category_id, title, description, created_at, updated_at) VALUES
(1, 'Правила пожарной безопасности', 'Необходимо соблюдать правила пожарной безопасности на территории предприятия. Не загромождайте проходы и выходы. При обнаружении возгорания сообщите ответственному сотруднику.', NOW(), NOW()),
(2, 'Использование рабочего компьютера', 'Рабочий компьютер предназначен для выполнения служебных задач. Не устанавливайте программы из неизвестных источников. При возникновении технических проблем обратитесь в IT-отдел.', NOW(), NOW()),
(3, 'Правила внутреннего распорядка', 'Сотрудники должны соблюдать установленный график работы и своевременно сообщать руководителю об отсутствии или изменении рабочего времени.', NOW(), NOW());
