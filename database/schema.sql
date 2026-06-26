CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE weather_stations (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE weather_devices (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  weather_station_id INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (weather_station_id) REFERENCES weather_stations(id)
);

CREATE TABLE weather_data (
  id INT AUTO_INCREMENT,
  temperature DECIMAL(10, 2),
  humidity DECIMAL(10, 2),
  weather_device_id INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (weather_device_id) REFERENCES weather_devices(id)
);

CREATE TABLE reservations (
  id INT AUTO_INCREMENT,
  weather_station_id INT,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (weather_station_id) REFERENCES weather_stations(id)
);

CREATE TABLE reports (
  id INT AUTO_INCREMENT,
  weather_station_id INT,
  report_date DATE NOT NULL,
  report_text TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (weather_station_id) REFERENCES weather_stations(id)
);

CREATE TABLE dashboard (
  id INT AUTO_INCREMENT,
  weather_station_id INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (weather_station_id) REFERENCES weather_stations(id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO weather_stations (name, description)
VALUES ('Station 1', 'This is the first weather station'),
       ('Station 2', 'This is the second weather station');

INSERT INTO weather_devices (name, description, weather_station_id)
VALUES ('Device 1', 'This is the first weather device', 1),
       ('Device 2', 'This is the second weather device', 1),
       ('Device 3', 'This is the third weather device', 2);

INSERT INTO weather_data (temperature, humidity, weather_device_id)
VALUES (20.00, 60.00, 1),
       (25.00, 70.00, 2),
       (30.00, 80.00, 3);

INSERT INTO reservations (weather_station_id, start_date, end_date)
VALUES (1, '2022-01-01', '2022-01-31'),
       (2, '2022-02-01', '2022-02-28');

INSERT INTO reports (weather_station_id, report_date, report_text)
VALUES (1, '2022-01-01', 'This is the first report'),
       (2, '2022-02-01', 'This is the second report');

INSERT INTO dashboard (weather_station_id)
VALUES (1);