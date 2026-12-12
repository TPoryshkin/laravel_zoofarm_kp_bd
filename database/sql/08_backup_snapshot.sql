-- Резервне копіювання засобами MySQL: щодобовий знімок таблиць у схему zoofarm_backup
CREATE DATABASE IF NOT EXISTS zoofarm_backup CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE zoofarm;
CREATE TABLE IF NOT EXISTS zoofarm_backup.backup_log (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  started_at DATETIME NOT NULL, finished_at DATETIME NULL, tables_copied INT NULL, rows_copied BIGINT NULL
) ENGINE=InnoDB;
DELIMITER $$
DROP PROCEDURE IF EXISTS sp_backup_snapshot $$
CREATE DEFINER = 'root'@'localhost' PROCEDURE sp_backup_snapshot()
BEGIN
  DECLARE done INT DEFAULT 0;
  DECLARE t VARCHAR(64);
  DECLARE n INT DEFAULT 0;
  DECLARE total BIGINT DEFAULT 0;
  DECLARE log_id INT;
  DECLARE cur CURSOR FOR SELECT table_name FROM information_schema.tables
    WHERE table_schema = 'zoofarm' AND table_type = 'BASE TABLE' ORDER BY table_name;
  DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;
  INSERT INTO zoofarm_backup.backup_log (started_at) VALUES (NOW());
  SET log_id = LAST_INSERT_ID();
  OPEN cur;
  copy_loop: LOOP
    FETCH cur INTO t;
    IF done THEN LEAVE copy_loop; END IF;
    SET @s = CONCAT('DROP TABLE IF EXISTS zoofarm_backup.`', t, '`');
    PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
    SET @s = CONCAT('CREATE TABLE zoofarm_backup.`', t, '` AS SELECT * FROM zoofarm.`', t, '`');
    PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
    SET @s = CONCAT('SELECT COUNT(*) INTO @c FROM zoofarm_backup.`', t, '`');
    PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
    SET total = total + @c;
    SET n = n + 1;
  END LOOP;
  CLOSE cur;
  UPDATE zoofarm_backup.backup_log SET finished_at = NOW(), tables_copied = n, rows_copied = total WHERE id = log_id;
END $$

-- Відновлення однієї таблиці-довідника зі знімка (тригери на довідниках не змінюють інших даних)
DROP PROCEDURE IF EXISTS sp_restore_table $$
CREATE DEFINER = 'root'@'localhost' PROCEDURE sp_restore_table(IN p_table VARCHAR(64))
BEGIN
  IF p_table NOT IN ('taxon','room','feed','feed_norm','work_type','work_norm','supplier','employee','users') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Відновлення зі знімка дозволене лише для довідників; журнали відновлюються з дампу';
  END IF;
  SET @s = CONCAT('REPLACE INTO zoofarm.`', p_table, '` SELECT * FROM zoofarm_backup.`', p_table, '`');
  PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
END $$

DROP EVENT IF EXISTS ev_daily_backup $$
CREATE DEFINER = 'root'@'localhost' EVENT ev_daily_backup
ON SCHEDULE EVERY 1 DAY STARTS (CURDATE() + INTERVAL 1 DAY + INTERVAL 2 HOUR)
DO CALL sp_backup_snapshot() $$
DELIMITER ;
