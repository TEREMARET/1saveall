-- Создаем базу данных
CREATE DATABASE IF NOT EXISTS uchus_rf CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE uchus_rf;

-- Таблица пользователей
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE COMMENT 'Только латиница и цифры, от 6 символов',
    password VARCHAR(255) NOT NULL COMMENT 'Хешированный пароль',
    fio VARCHAR(255) NOT NULL COMMENT 'ФИО',
    phone VARCHAR(20) NOT NULL COMMENT 'Телефон',
    email VARCHAR(100) NOT NULL COMMENT 'E-mail',
    role ENUM('user', 'admin') DEFAULT 'user' COMMENT 'Роль в системе',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица курсов
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL COMMENT 'Название курса',
    description TEXT COMMENT 'Описание курса',
    category VARCHAR(100) COMMENT 'Категория'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица заявок
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    start_date DATE NOT NULL COMMENT 'Дата начала обучения',
    payment_method VARCHAR(100) NOT NULL COMMENT 'Способ оплаты',
    status ENUM('Новая', 'Идет обучение', 'Обучение завершено') DEFAULT 'Новая' COMMENT 'Статус заявки',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица отзывов
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    application_id INT NOT NULL,
    text TEXT NOT NULL COMMENT 'Текст отзыва',
    rating TINYINT NOT NULL COMMENT 'Оценка от 1 до 5',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Наполняем таблицу курсов тестовыми данными
INSERT INTO courses (title, description, category) VALUES
('Повышение квалификации в сфере IT', 'Курс для разработчиков и тестировщиков. 72 часа.', 'Повышение квалификации'),
('Охрана труда для руководителей', 'Обязательный курс для всех руководителей организаций. 40 часов.', 'Охрана труда'),
('Профессиональная переподготовка: Педагог', 'Курс для получения новой квалификации. 250+ часов.', 'Переподготовка'),
('Кибербезопасность: базовый курс', 'Защита персональных данных и основы инфобеза. 36 часов.', 'Повышение квалификации'),
('Управление проектами', 'Методологии Agile, Scrum, Kanban. 48 часов.', 'Повышение квалификации');