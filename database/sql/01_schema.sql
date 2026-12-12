-- =========================================================
-- БД "zoofarm": облік тварин у звіроводському господарстві
-- Варіант 102. MySQL 8.0
-- =========================================================
DROP DATABASE IF EXISTS zoofarm;
CREATE DATABASE zoofarm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE zoofarm;

-- Класифікатор тварин (динамічна ієрархія: клас > ряд > родина > рід > вид)
CREATE TABLE taxon (
  id          SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  parent_id   SMALLINT UNSIGNED NULL,
  name        VARCHAR(100) NOT NULL,
  latin_name  VARCHAR(100) NULL,
  taxon_rank  ENUM('клас','ряд','родина','рід','вид') NOT NULL,
  description VARCHAR(255) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_taxon_name (name),
  KEY fk_taxon_parent (parent_id),
  CONSTRAINT fk_taxon_parent FOREIGN KEY (parent_id) REFERENCES taxon (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Приміщення господарства
CREATE TABLE room (
  id           TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name         VARCHAR(50) NOT NULL,
  room_type    ENUM('шед','вольєр','клітковий блок','карантин','ізолятор') NOT NULL,
  area         DECIMAL(7,2) NOT NULL,
  capacity     SMALLINT UNSIGNED NOT NULL,
  animal_count SMALLINT UNSIGNED NOT NULL DEFAULT 0,   -- денормалізоване поле
  description  VARCHAR(255) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_room_name (name),
  CONSTRAINT chk_room_area CHECK (area > 0),
  CONSTRAINT chk_room_capacity CHECK (capacity > 0)
) ENGINE=InnoDB;

-- Тварини
CREATE TABLE animal (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name         VARCHAR(50) NOT NULL,
  taxon_id     SMALLINT UNSIGNED NOT NULL,
  room_id      TINYINT UNSIGNED NOT NULL,
  mother_id    INT UNSIGNED NULL,
  sex          ENUM('самець','самиця') NOT NULL,
  birth_date   DATE NOT NULL,
  arrival_date DATE NOT NULL,
  weight       DECIMAL(6,2) NULL,
  color        VARCHAR(50) NULL,
  status       ENUM('утримується','продано','вибула') NOT NULL DEFAULT 'утримується',
  notes        VARCHAR(255) NULL,
  PRIMARY KEY (id),
  KEY fk_animal_taxon (taxon_id),
  KEY fk_animal_room (room_id),
  KEY fk_animal_mother (mother_id),
  CONSTRAINT fk_animal_taxon  FOREIGN KEY (taxon_id)  REFERENCES taxon (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_animal_room   FOREIGN KEY (room_id)   REFERENCES room (id)  ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_animal_mother FOREIGN KEY (mother_id) REFERENCES animal (id) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT chk_animal_weight CHECK (weight IS NULL OR weight > 0),
  CONSTRAINT chk_animal_dates CHECK (arrival_date >= birth_date)
) ENGINE=InnoDB;

-- Корми
CREATE TABLE feed (
  id        SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name      VARCHAR(100) NOT NULL,
  feed_type ENUM('м''ясний','рибний','зерновий','комбікорм','овочевий','грубий','молочний','вітамінний') NOT NULL,
  unit      ENUM('кг','л','шт') NOT NULL DEFAULT 'кг',
  price     DECIMAL(8,2) NOT NULL,
  stock_qty DECIMAL(10,2) NOT NULL DEFAULT 0,    -- денормалізоване поле (надходження - видача)
  min_stock DECIMAL(10,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_feed_name (name),
  CONSTRAINT chk_feed_price CHECK (price >= 0),
  CONSTRAINT chk_feed_stock CHECK (stock_qty >= 0)
) ENGINE=InnoDB;

-- Норми годування для таксона (успадковуються нащадками в ієрархії)
CREATE TABLE feed_norm (
  taxon_id  SMALLINT UNSIGNED NOT NULL,
  feed_id   SMALLINT UNSIGNED NOT NULL,
  daily_qty DECIMAL(7,3) NOT NULL,    -- на одну тварину на добу
  PRIMARY KEY (taxon_id, feed_id),
  KEY fk_feed_norm_feed (feed_id),
  CONSTRAINT fk_feed_norm_taxon FOREIGN KEY (taxon_id) REFERENCES taxon (id) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_feed_norm_feed  FOREIGN KEY (feed_id)  REFERENCES feed (id)  ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT chk_feed_norm_qty CHECK (daily_qty > 0)
) ENGINE=InnoDB;

-- Види робіт з догляду
CREATE TABLE work_type (
  id           SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name         VARCHAR(100) NOT NULL,
  description  VARCHAR(255) NULL,
  duration_min SMALLINT UNSIGNED NOT NULL,   -- тривалість на одну тварину, хв
  PRIMARY KEY (id),
  UNIQUE KEY uq_work_type_name (name)
) ENGINE=InnoDB;

-- Регламент робіт для таксона (періодичність, успадковується нащадками)
CREATE TABLE work_norm (
  taxon_id     SMALLINT UNSIGNED NOT NULL,
  work_type_id SMALLINT UNSIGNED NOT NULL,
  period_days  SMALLINT UNSIGNED NOT NULL,
  PRIMARY KEY (taxon_id, work_type_id),
  KEY fk_work_norm_type (work_type_id),
  CONSTRAINT fk_work_norm_taxon FOREIGN KEY (taxon_id)     REFERENCES taxon (id)     ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_work_norm_type  FOREIGN KEY (work_type_id) REFERENCES work_type (id) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT chk_work_norm_period CHECK (period_days > 0)
) ENGINE=InnoDB;

-- Працівники
CREATE TABLE employee (
  id        SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name VARCHAR(100) NOT NULL,
  position  VARCHAR(50) NOT NULL,
  phone     VARCHAR(100) NULL,
  hire_date DATE NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

-- Постачальники кормів
CREATE TABLE supplier (
  id      SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name    VARCHAR(100) NOT NULL,
  phone   VARCHAR(100) NULL,
  address VARCHAR(255) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_supplier_name (name)
) ENGINE=InnoDB;

-- Надходження (закупівлі) кормів
CREATE TABLE feed_receipt (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  feed_id      SMALLINT UNSIGNED NOT NULL,
  supplier_id  SMALLINT UNSIGNED NOT NULL,
  receipt_date DATE NOT NULL,
  qty          DECIMAL(10,2) NOT NULL,
  price        DECIMAL(8,2) NOT NULL,
  total_sum    DECIMAL(12,2) NOT NULL DEFAULT 0,  -- денормалізоване поле qty*price
  PRIMARY KEY (id),
  KEY fk_receipt_feed (feed_id),
  KEY fk_receipt_supplier (supplier_id),
  CONSTRAINT fk_receipt_feed     FOREIGN KEY (feed_id)     REFERENCES feed (id)     ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_receipt_supplier FOREIGN KEY (supplier_id) REFERENCES supplier (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_receipt_qty CHECK (qty > 0)
) ENGINE=InnoDB;

-- Видача (витрата) кормів у приміщення
CREATE TABLE feeding (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  room_id     TINYINT UNSIGNED NOT NULL,
  feed_id     SMALLINT UNSIGNED NOT NULL,
  employee_id SMALLINT UNSIGNED NOT NULL,
  fed_at      DATETIME NOT NULL,
  qty         DECIMAL(9,2) NOT NULL,
  PRIMARY KEY (id),
  KEY fk_feeding_room (room_id),
  KEY fk_feeding_feed (feed_id),
  KEY fk_feeding_employee (employee_id),
  CONSTRAINT fk_feeding_room     FOREIGN KEY (room_id)     REFERENCES room (id)     ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_feeding_feed     FOREIGN KEY (feed_id)     REFERENCES feed (id)     ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_feeding_employee FOREIGN KEY (employee_id) REFERENCES employee (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_feeding_qty CHECK (qty > 0)
) ENGINE=InnoDB;

-- Журнал виконаних робіт з догляду
CREATE TABLE work_log (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  animal_id    INT UNSIGNED NOT NULL,
  work_type_id SMALLINT UNSIGNED NOT NULL,
  employee_id  SMALLINT UNSIGNED NOT NULL,
  performed_at DATETIME NOT NULL,
  notes        VARCHAR(255) NULL,
  PRIMARY KEY (id),
  KEY fk_work_log_animal (animal_id),
  KEY fk_work_log_type (work_type_id),
  KEY fk_work_log_employee (employee_id),
  CONSTRAINT fk_work_log_animal   FOREIGN KEY (animal_id)    REFERENCES animal (id)    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_work_log_type     FOREIGN KEY (work_type_id) REFERENCES work_type (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_work_log_employee FOREIGN KEY (employee_id)  REFERENCES employee (id)  ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Користувачі веб-застосунку
CREATE TABLE users (
  id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name           VARCHAR(100) NOT NULL,
  email          VARCHAR(100) NOT NULL,
  password       VARCHAR(255) NOT NULL,
  role           ENUM('admin','zootechnician','viewer') NOT NULL DEFAULT 'viewer',
  remember_token VARCHAR(100) NULL,
  created_at     TIMESTAMP NULL,
  updated_at     TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;
