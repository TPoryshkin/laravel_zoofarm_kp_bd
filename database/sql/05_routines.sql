USE zoofarm;
DELIMITER $$

-- Тригер журналювання змін залишку корму (використовує таблицю з ПР4)
DROP TRIGGER IF EXISTS feed_AU $$
CREATE TRIGGER feed_AU AFTER UPDATE ON feed
FOR EACH ROW
BEGIN
  IF NEW.stock_qty <> OLD.stock_qty THEN
    INSERT INTO feed_stock_log (feed_id, old_qty, new_qty, reason, db_user, logged_at)
    VALUES (NEW.id, OLD.stock_qty, NEW.stock_qty, 'зміна залишку', CURRENT_USER(), NOW());
  END IF;
END $$

-- Повний шлях таксона в ієрархії
DROP FUNCTION IF EXISTS fn_taxon_path $$
CREATE FUNCTION fn_taxon_path(p_id SMALLINT UNSIGNED) RETURNS VARCHAR(500)
READS SQL DATA
BEGIN
  DECLARE v_path VARCHAR(500) DEFAULT '';
  DECLARE v_name VARCHAR(100);
  DECLARE v_parent SMALLINT UNSIGNED;
  DECLARE v_cur SMALLINT UNSIGNED DEFAULT p_id;
  WHILE v_cur IS NOT NULL DO
    SELECT name, parent_id INTO v_name, v_parent FROM taxon WHERE id = v_cur;
    SET v_path = IF(v_path = '', v_name, CONCAT(v_name, ' / ', v_path));
    SET v_cur = v_parent;
  END WHILE;
  RETURN v_path;
END $$

-- Кількість тварин, що утримуються, у піддереві таксона
DROP FUNCTION IF EXISTS fn_taxon_animal_count $$
CREATE FUNCTION fn_taxon_animal_count(p_id SMALLINT UNSIGNED) RETURNS INT
READS SQL DATA
BEGIN
  DECLARE v_cnt INT;
  WITH RECURSIVE sub AS (
    SELECT id FROM taxon WHERE id = p_id
    UNION ALL
    SELECT t.id FROM taxon t JOIN sub ON t.parent_id = sub.id
  )
  SELECT COUNT(*) INTO v_cnt FROM animal a JOIN sub ON sub.id = a.taxon_id
  WHERE a.status = 'утримується';
  RETURN v_cnt;
END $$

-- На скільки днів вистачить корму
DROP FUNCTION IF EXISTS fn_feed_days_left $$
CREATE FUNCTION fn_feed_days_left(p_feed_id SMALLINT UNSIGNED) RETURNS INT
READS SQL DATA
BEGIN
  DECLARE v_stock DECIMAL(10,2);
  DECLARE v_need DECIMAL(10,3);
  SELECT stock_qty INTO v_stock FROM feed WHERE id = p_feed_id;
  SELECT SUM(daily_qty) INTO v_need FROM v_animal_feed_norm WHERE feed_id = p_feed_id;
  IF v_need IS NULL OR v_need = 0 THEN RETURN NULL; END IF;
  RETURN FLOOR(v_stock / v_need);
END $$

-- Звіт: необхідні закупівлі кормів на p_days днів (7 - тиждень, 30 - місяць)
DROP PROCEDURE IF EXISTS sp_purchase_plan $$
CREATE PROCEDURE sp_purchase_plan(IN p_days INT)
BEGIN
  SELECT f.id, f.name AS feed, f.unit,
         ROUND(COALESCE(SUM(n.daily_qty), 0), 3) AS daily_need,
         ROUND(COALESCE(SUM(n.daily_qty), 0) * p_days, 2) AS period_need,
         f.stock_qty, f.min_stock,
         GREATEST(ROUND(COALESCE(SUM(n.daily_qty), 0) * p_days + f.min_stock - f.stock_qty, 2), 0) AS to_buy,
         ROUND(GREATEST(COALESCE(SUM(n.daily_qty), 0) * p_days + f.min_stock - f.stock_qty, 0) * f.price, 2) AS cost
  FROM feed f LEFT JOIN v_animal_feed_norm n ON n.feed_id = f.id
  GROUP BY f.id, f.name, f.unit, f.stock_qty, f.min_stock, f.price
  HAVING to_buy > 0
  ORDER BY cost DESC;
END $$

-- Звіт: роботи з догляду на наступні p_days днів (за видами робіт і приміщеннями)
DROP PROCEDURE IF EXISTS sp_work_plan $$
CREATE PROCEDURE sp_work_plan(IN p_days INT)
BEGIN
  WITH due AS (
    SELECT n.animal_id, n.room_id, n.work_type_id, n.period_days,
           GREATEST(COALESCE(DATE(MAX(l.performed_at)) + INTERVAL n.period_days DAY, CURDATE()), CURDATE()) AS next_due
    FROM v_animal_work_norm n
    LEFT JOIN work_log l ON l.animal_id = n.animal_id AND l.work_type_id = n.work_type_id
    GROUP BY n.animal_id, n.room_id, n.work_type_id, n.period_days
  ), cnt AS (
    SELECT due.*,
           CASE WHEN next_due < CURDATE() + INTERVAL p_days DAY
                THEN FLOOR(DATEDIFF(CURDATE() + INTERVAL p_days - 1 DAY, next_due) / period_days) + 1
                ELSE 0 END AS times
    FROM due
  )
  SELECT w.name AS work_type, r.name AS room,
         COUNT(DISTINCT CASE WHEN c.times > 0 THEN c.animal_id END) AS animals,
         SUM(c.times) AS jobs,
         ROUND(SUM(c.times) * w.duration_min / 60, 1) AS hours
  FROM cnt c
  JOIN work_type w ON w.id = c.work_type_id
  JOIN room r ON r.id = c.room_id
  GROUP BY w.name, r.name, w.duration_min
  HAVING jobs > 0
  ORDER BY w.name, r.name;
END $$

-- Детальний графік: перша дата наступного виконання кожної роботи для кожної тварини
DROP PROCEDURE IF EXISTS sp_work_schedule $$
CREATE PROCEDURE sp_work_schedule(IN p_days INT, IN p_room_id TINYINT UNSIGNED)
BEGIN
  SELECT a.id AS animal_id, a.name AS animal, r.name AS room, w.name AS work_type, n.period_days,
         DATE(MAX(l.performed_at)) AS last_done,
         GREATEST(COALESCE(DATE(MAX(l.performed_at)) + INTERVAL n.period_days DAY, CURDATE()), CURDATE()) AS next_due,
         (COALESCE(DATE(MAX(l.performed_at)) + INTERVAL n.period_days DAY, CURDATE()) < CURDATE()) AS overdue
  FROM v_animal_work_norm n
  JOIN animal a ON a.id = n.animal_id
  JOIN room r ON r.id = n.room_id
  JOIN work_type w ON w.id = n.work_type_id
  LEFT JOIN work_log l ON l.animal_id = n.animal_id AND l.work_type_id = n.work_type_id
  WHERE p_room_id IS NULL OR n.room_id = p_room_id
  GROUP BY a.id, a.name, r.name, w.name, n.period_days
  HAVING next_due < CURDATE() + INTERVAL p_days DAY
  ORDER BY next_due, r.name, a.name;
END $$

-- Поточна кількість тварин (за видами та приміщеннями)
DROP PROCEDURE IF EXISTS sp_current_animals $$
CREATE PROCEDURE sp_current_animals()
BEGIN
  SELECT t.name AS species, r.name AS room,
         SUM(a.sex = 'самець') AS males, SUM(a.sex = 'самиця') AS females, COUNT(*) AS total
  FROM animal a JOIN taxon t ON t.id = a.taxon_id JOIN room r ON r.id = a.room_id
  WHERE a.status = 'утримується'
  GROUP BY t.name, r.name WITH ROLLUP;
END $$

-- Переведення тварини в інше приміщення з фіксацією в журналі робіт
DROP PROCEDURE IF EXISTS sp_move_animal $$
CREATE PROCEDURE sp_move_animal(IN p_animal_id INT UNSIGNED, IN p_room_id TINYINT UNSIGNED, IN p_employee_id SMALLINT UNSIGNED)
BEGIN
  DECLARE v_old VARCHAR(50);
  DECLARE v_new VARCHAR(50);
  DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
  START TRANSACTION;
  SELECT r.name INTO v_old FROM animal a JOIN room r ON r.id = a.room_id WHERE a.id = p_animal_id;
  SELECT name INTO v_new FROM room WHERE id = p_room_id;
  UPDATE animal SET room_id = p_room_id WHERE id = p_animal_id;
  INSERT INTO work_log (animal_id, work_type_id, employee_id, performed_at, notes)
  VALUES (p_animal_id, 3, p_employee_id, NOW(), CONCAT('Переведено: ', v_old, ' -> ', v_new));
  COMMIT;
END $$

DELIMITER ;
