-- База данных сайта «ЭкоХод». Импорт в пустую базу: phpMyAdmin → Импорт.
CREATE DATABASE IF NOT EXISTS velorent CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE velorent;
SET NAMES utf8mb4;

CREATE TABLE role (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  role_id INT NOT NULL DEFAULT 2,
  FOREIGN KEY (role_id) REFERENCES role(id)
) ENGINE=InnoDB;

CREATE TABLE bike_type (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type VARCHAR(255) NOT NULL,
  description TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE bike_status (
  id INT AUTO_INCREMENT PRIMARY KEY,
  status VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE bike (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  type_id INT NOT NULL,
  status_id INT NOT NULL,
  image VARCHAR(255) NOT NULL,
  FOREIGN KEY (type_id) REFERENCES bike_type(id),
  FOREIGN KEY (status_id) REFERENCES bike_status(id)
) ENGINE=InnoDB;

CREATE TABLE rental_status (
  id INT AUTO_INCREMENT PRIMARY KEY,
  status VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE rental (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  bike_id INT NOT NULL,
  start_time DATETIME NOT NULL,
  end_time DATETIME NOT NULL,
  status_id INT NOT NULL DEFAULT 1,
  FOREIGN KEY (user_id) REFERENCES user(id),
  FOREIGN KEY (bike_id) REFERENCES bike(id),
  FOREIGN KEY (status_id) REFERENCES rental_status(id)
) ENGINE=InnoDB;

-- Номера ролей и статусов используются в коде — не меняйте их
INSERT INTO role (id, name) VALUES (1, 'Администратор'), (2, 'Пользователь');
INSERT INTO bike_status (id, status) VALUES (1, 'Доступен'), (2, 'На обслуживании');
INSERT INTO rental_status (id, status) VALUES (1, 'Новая'), (2, 'Подтверждена'), (3, 'Отменена'), (4, 'Завершена');

-- Тестовые учётные записи: admin@ecohod.ru / admin12345, anna@ecohod.ru / user12345
INSERT INTO user (id, email, password_hash, phone, role_id) VALUES
  (1, 'admin@ecohod.ru', '$2y$13$Q4x6bctCzjVemHvmrszY1e5iA9ot5bioMKR1Dzd8FZCM9wPkbziVa', '+7 900 000-00-01', 1),
  (2, 'anna@ecohod.ru',  '$2y$13$tcjSMtOMdSb7Ko3T4gnDaupn3/EaR28RWqMl/s08lz7dYCfRH44eq', '+7 900 000-00-02', 2);

INSERT INTO bike_type (id, type, description) VALUES
  (1, 'Городской', 'Удобная низкая рама, мягкое гелевое седло и передняя корзина.'),
  (2, 'Круизер', 'Широкие мягкие шины, плетёная корзина и плавная передняя амортизация.'),
  (3, 'Складной', 'Лёгкий и манёвренный складной велосипед, идеально подходит для невысокого роста.'),
  (4, 'Семейный', 'Мягкое пассажирское сиденье с подножками, усиленный мотор и подставка.');

INSERT INTO bike (id, name, type_id, status_id, image) VALUES
  (1, 'Листва Комфорт', 1, 1, 'listva_comfort.jpg'),
  (2, 'Кедр Круизер S2', 2, 1, 'oliva_c0mpact.jpg'),
  (3, 'Олива Компакт', 3, 1, 'cedr_cruiser.jpg'),
  (4, 'Мох Семейный', 4, 1, 'moh_family.jpg');
