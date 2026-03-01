-- Создание базы данных
CREATE DATABASE world_transfer;

-- Использование базы данных
USE world_transfer;

-- Создание таблицы Users (Пользователи)
CREATE TABLE users
(
    id       INT PRIMARY KEY AUTO_INCREMENT,
    role     VARCHAR(50),
    username VARCHAR(100) UNIQUE,
    email    VARCHAR(255) UNIQUE,
    password VARCHAR(255)
);

-- Создание таблицы Vehicles (Транспортные средства)
CREATE TABLE vehicles
(
    id     INT PRIMARY KEY AUTO_INCREMENT,
    type   VARCHAR(50),
    tariff FLOAT
);

-- Создание таблицы Available_Routes (Доступные маршруты)
CREATE TABLE available_routes
(
    id           INT PRIMARY KEY AUTO_INCREMENT,
    start        VARCHAR(255),
    destination  VARCHAR(255),
    pick_up_time DATETIME,
    vehicle_id   INT,
    route_price  DECIMAL(10, 2),
    FOREIGN KEY (vehicle_id) REFERENCES vehicles (id)
);

-- Создание таблицы Drivers (Водители)
CREATE TABLE drivers
(
    id       INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE
);

-- Создание таблицы Bookings (Бронирования)
CREATE TABLE bookings
(
    id                INT PRIMARY KEY AUTO_INCREMENT,
    user_id           INT,
    route_id          INT,
    driver_id         INT, -- Новый столбец для связи с водителем
    booking_date_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_price       DECIMAL(10, 2),
    passengers_count  INT,
    FOREIGN KEY (user_id) REFERENCES users (id),
    FOREIGN KEY (route_id) REFERENCES available_routes (id),
    FOREIGN KEY (driver_id) REFERENCES drivers (id)
);

INSERT INTO vehicles (type, tariff)
VALUES ('Economy', 1),
       ('Sedan', 1.5),
       ('Van', 2),
       ('Business', 3);

INSERT INTO drivers (username)
VALUES ('John Doe'),
       ('Jane Smith'),
       ('Mark Johnson'),
       ('Emily Davis'),
       ('Michael Brown'),
       ('Jessica Wilson'),
       ('David Moore'),
       ('Sarah Taylor'),
       ('James Anderson'),
       ('Linda Thomas');

INSERT INTO available_routes (start, destination, pick_up_time, vehicle_id, route_price)
VALUES ('50670 Cologne, Hansaring 115', 'Airport Cologne/Bonn', '2026-03-01 08:00:00', 1, 10.00),
       ('50670 Cologne, Hansaring 115', 'Airport Düsseldorf', '2026-03-01 09:00:00', 2, 15.00),
       ('50670 Cologne, Hansaring 115', '53332 Bornheim, Hauptweg 2', '2026-03-01 10:00:00', 3, 20.00),
       ('50670 Cologne, Hansaring 115', 'Cologne Main Station', '2026-03-01 11:00:00', 4, 25.00),
       ('50670 Cologne, Hansaring 115', 'Düsseldorf Main Station', '2026-03-01 12:00:00', 1, 18.00),
       ('Airport Cologne/Bonn', '50670 Cologne, Hansaring 115', '2026-03-01 13:00:00', 2, 12.00),
       ('Airport Cologne/Bonn', '53332 Bornheim, Hauptweg 2', '2026-03-01 14:00:00', 3, 22.00),
       ('Airport Cologne/Bonn', 'Cologne Main Station', '2026-03-01 15:00:00', 4, 28.00),
       ('Airport Cologne/Bonn', 'Düsseldorf Main Station', '2026-03-01 16:00:00', 1, 14.00),
       ('Airport Düsseldorf', '50670 Cologne, Hansaring 115', '2026-03-01 17:00:00', 2, 16.00),
       ('Airport Düsseldorf', '53332 Bornheim, Hauptweg 2', '2026-03-01 18:00:00', 3, 23.00),
       ('Airport Düsseldorf', 'Cologne Main Station', '2026-03-01 19:00:00', 4, 30.00),
       ('Airport Düsseldorf', 'Düsseldorf Main Station', '2026-03-01 20:00:00', 1, 17.00),
       ('53332 Bornheim, Hauptweg 2', '50670 Cologne, Hansaring 115', '2026-03-02 12:00:00', 2, 13.00),
       ('53332 Bornheim, Hauptweg 2', 'Airport Cologne/Bonn', '2026-03-02 13:00:00', 3, 21.00),
       ('53332 Bornheim, Hauptweg 2', 'Cologne Main Station', '2026-03-02 14:00:00', 4, 26.00),
       ('53332 Bornheim, Hauptweg 2', 'Düsseldorf Main Station', '2026-03-02 15:00:00', 1, 19.00),
       ('Cologne Main Station', '50670 Cologne, Hansaring 115', '2026-03-02 16:00:00', 2, 14.50),
       ('Cologne Main Station', 'Airport Cologne/Bonn', '2026-03-02 17:00:00', 3, 22.50),
       ('Cologne Main Station', 'Airport Düsseldorf', '2026-03-02 18:00:00', 4, 27.50),
       ('Cologne Main Station', '53332 Bornheim, Hauptweg 2', '2026-03-02 19:00:00', 1, 20.00);