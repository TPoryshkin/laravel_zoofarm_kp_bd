-- =========================================================
-- Безпека БД zoofarm: шифрування, користувачі, резервування
-- Виконується від імені root
-- =========================================================

-- ---------- 1. Шифрування персональних даних (телефони працівників) ----------
-- Ключ шифрування зберігається в окремій схемі, доступній лише адміністратору
CREATE DATABASE IF NOT EXISTS zoofarm_secure CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS zoofarm_secure.security_key (
  id        TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  key_value VARCHAR(64) NOT NULL,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB;
INSERT IGNORE INTO zoofarm_secure.security_key VALUES (1, SHA2('Zoofarm-102-secret-key', 256), NOW());

USE zoofarm;
DELIMITER $$

DROP FUNCTION IF EXISTS fn_secret_key $$
CREATE DEFINER = 'root'@'localhost' FUNCTION fn_secret_key() RETURNS VARCHAR(64)
READS SQL DATA SQL SECURITY DEFINER
BEGIN
  RETURN (SELECT key_value FROM zoofarm_secure.security_key WHERE id = 1);
END $$

DROP FUNCTION IF EXISTS fn_encrypt $$
CREATE DEFINER = 'root'@'localhost' FUNCTION fn_encrypt(p_text VARCHAR(255)) RETURNS VARCHAR(600)
READS SQL DATA SQL SECURITY DEFINER
BEGIN
  IF p_text IS NULL OR p_text = '' THEN RETURN p_text; END IF;
  RETURN HEX(AES_ENCRYPT(p_text, UNHEX(fn_secret_key())));
END $$

DROP FUNCTION IF EXISTS fn_decrypt $$
CREATE DEFINER = 'root'@'localhost' FUNCTION fn_decrypt(p_hex VARCHAR(600)) RETURNS VARCHAR(255)
READS SQL DATA SQL SECURITY DEFINER
BEGIN
  IF p_hex IS NULL OR p_hex = '' THEN RETURN p_hex; END IF;
  RETURN CAST(AES_DECRYPT(UNHEX(p_hex), UNHEX(fn_secret_key())) AS CHAR CHARACTER SET utf8mb4);
END $$

-- Процедура початкового шифрування всіх телефонів (ще не зашифрованих)
DROP PROCEDURE IF EXISTS sp_encrypt_phones $$
CREATE DEFINER = 'root'@'localhost' PROCEDURE sp_encrypt_phones()
SQL SECURITY DEFINER
BEGIN
  SET @zoo_raw = 1;   -- вимикає повторне шифрування в тригерах
  UPDATE employee SET phone = fn_encrypt(phone) WHERE phone LIKE '+%';
  UPDATE supplier SET phone = fn_encrypt(phone) WHERE phone LIKE '+%';
  SET @zoo_raw = NULL;
END $$

-- Процедура дешифрування всіх телефонів (наприклад, перед зміною ключа)
DROP PROCEDURE IF EXISTS sp_decrypt_phones $$
CREATE DEFINER = 'root'@'localhost' PROCEDURE sp_decrypt_phones()
SQL SECURITY DEFINER
BEGIN
  SET @zoo_raw = 1;
  UPDATE employee SET phone = fn_decrypt(phone) WHERE phone NOT LIKE '+%';
  UPDATE supplier SET phone = fn_decrypt(phone) WHERE phone NOT LIKE '+%';
  SET @zoo_raw = NULL;
END $$

-- Автоматичне шифрування під час вставки та зміни
DROP TRIGGER IF EXISTS employee_BI $$
CREATE DEFINER = 'root'@'localhost' TRIGGER employee_BI BEFORE INSERT ON employee
FOR EACH ROW
BEGIN
  IF @zoo_raw IS NULL THEN SET NEW.phone = fn_encrypt(NEW.phone); END IF;
END $$

DROP TRIGGER IF EXISTS employee_BU $$
CREATE DEFINER = 'root'@'localhost' TRIGGER employee_BU BEFORE UPDATE ON employee
FOR EACH ROW
BEGIN
  IF @zoo_raw IS NULL AND NOT (NEW.phone <=> OLD.phone) THEN
    SET NEW.phone = fn_encrypt(NEW.phone);
  END IF;
END $$

DROP TRIGGER IF EXISTS supplier_BI $$
CREATE DEFINER = 'root'@'localhost' TRIGGER supplier_BI BEFORE INSERT ON supplier
FOR EACH ROW
BEGIN
  IF @zoo_raw IS NULL THEN SET NEW.phone = fn_encrypt(NEW.phone); END IF;
END $$

DROP TRIGGER IF EXISTS supplier_BU $$
CREATE DEFINER = 'root'@'localhost' TRIGGER supplier_BU BEFORE UPDATE ON supplier
FOR EACH ROW
BEGIN
  IF @zoo_raw IS NULL AND NOT (NEW.phone <=> OLD.phone) THEN
    SET NEW.phone = fn_encrypt(NEW.phone);
  END IF;
END $$
DELIMITER ;

-- Представлення з розшифрованими телефонами
CREATE OR REPLACE DEFINER = 'root'@'localhost' SQL SECURITY DEFINER VIEW v_employee AS
SELECT id, full_name, position, fn_decrypt(phone) AS phone, hire_date FROM employee;
CREATE OR REPLACE DEFINER = 'root'@'localhost' SQL SECURITY DEFINER VIEW v_supplier AS
SELECT id, name, fn_decrypt(phone) AS phone, address FROM supplier;

CALL sp_encrypt_phones();

-- ---------- 2. Ролі та користувачі БД ----------
DROP ROLE IF EXISTS zoo_role_reader, zoo_role_writer, zoo_role_operator;
CREATE ROLE zoo_role_reader, zoo_role_writer, zoo_role_operator;
GRANT SELECT, EXECUTE ON zoofarm.* TO zoo_role_reader;            -- лише читання та звіти
GRANT INSERT ON zoofarm.* TO zoo_role_writer;                     -- лише внесення даних
GRANT SELECT, INSERT, UPDATE, DELETE, EXECUTE ON zoofarm.* TO zoo_role_operator;  -- читання і запис

DROP USER IF EXISTS 'zoo_admin'@'localhost', 'zoo_reader'@'localhost', 'zoo_writer'@'localhost',
                    'zoo_operator'@'localhost', 'zoo_operator'@'127.0.0.1', 'zoo_backup'@'localhost',
                    'zoo_app'@'localhost', 'zoo_app'@'127.0.0.1';

-- Адміністратор БД
CREATE USER 'zoo_admin'@'localhost' IDENTIFIED BY 'ZooAdm_2026!' PASSWORD EXPIRE INTERVAL 90 DAY FAILED_LOGIN_ATTEMPTS 5 PASSWORD_LOCK_TIME 1;
GRANT ALL PRIVILEGES ON zoofarm.* TO 'zoo_admin'@'localhost' WITH GRANT OPTION;
GRANT ALL PRIVILEGES ON zoofarm_secure.* TO 'zoo_admin'@'localhost';
GRANT ALL PRIVILEGES ON zoofarm_backup.* TO 'zoo_admin'@'localhost';
GRANT CREATE USER, CREATE ROLE, DROP ROLE, EVENT, PROCESS, RELOAD ON *.* TO 'zoo_admin'@'localhost';
GRANT SELECT ON mysql.* TO 'zoo_admin'@'localhost';
GRANT zoo_role_reader, zoo_role_writer, zoo_role_operator TO 'zoo_admin'@'localhost' WITH ADMIN OPTION;

-- Користувач, що може тільки читати дані
CREATE USER 'zoo_reader'@'localhost' IDENTIFIED BY 'ZooRead_2026!';
GRANT zoo_role_reader TO 'zoo_reader'@'localhost';
SET DEFAULT ROLE zoo_role_reader TO 'zoo_reader'@'localhost';

-- Користувач, що може тільки вносити дані
CREATE USER 'zoo_writer'@'localhost' IDENTIFIED BY 'ZooWrite_2026!';
GRANT zoo_role_writer TO 'zoo_writer'@'localhost';
SET DEFAULT ROLE zoo_role_writer TO 'zoo_writer'@'localhost';

-- Користувач, що може читати та писати (використовується веб-застосунком)
CREATE USER 'zoo_operator'@'localhost' IDENTIFIED BY 'ZooOper_2026!';
CREATE USER 'zoo_operator'@'127.0.0.1' IDENTIFIED BY 'ZooOper_2026!';
GRANT zoo_role_operator TO 'zoo_operator'@'localhost', 'zoo_operator'@'127.0.0.1';
SET DEFAULT ROLE zoo_role_operator TO 'zoo_operator'@'localhost', 'zoo_operator'@'127.0.0.1';

-- Технічний користувач для резервного копіювання
CREATE USER 'zoo_backup'@'localhost' IDENTIFIED BY 'ZooBack_2026!';
GRANT SELECT, SHOW VIEW, TRIGGER, EVENT, LOCK TABLES ON zoofarm.* TO 'zoo_backup'@'localhost';
GRANT SELECT, EVENT, LOCK TABLES ON zoofarm_secure.* TO 'zoo_backup'@'localhost';
GRANT SHOW_ROUTINE ON *.* TO 'zoo_backup'@'localhost';
FLUSH PRIVILEGES;
