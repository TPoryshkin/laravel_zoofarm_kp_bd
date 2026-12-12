USE zoofarm;

-- ---------- 1. Кластеризація (секціонування) таблиці видачі кормів ----------
DROP TABLE IF EXISTS feeding_pt;
CREATE TABLE feeding_pt (
  id          INT UNSIGNED NOT NULL,
  room_id     TINYINT UNSIGNED NOT NULL,
  feed_id     SMALLINT UNSIGNED NOT NULL,
  employee_id SMALLINT UNSIGNED NOT NULL,
  fed_at      DATETIME NOT NULL,
  qty         DECIMAL(9,2) NOT NULL,
  PRIMARY KEY (id, fed_at),
  KEY ix_feeding_pt_feed (feed_id, fed_at)
) ENGINE=InnoDB
PARTITION BY RANGE COLUMNS (fed_at) (
  PARTITION p2026_09 VALUES LESS THAN ('2026-10-01'),
  PARTITION p2026_10 VALUES LESS THAN ('2026-11-01'),
  PARTITION p2026_11 VALUES LESS THAN ('2026-12-01'),
  PARTITION p2026_12 VALUES LESS THAN ('2027-01-01'),
  PARTITION p_future VALUES LESS THAN (MAXVALUE)
);
INSERT INTO feeding_pt SELECT id, room_id, feed_id, employee_id, fed_at, qty FROM feeding;

-- ---------- 2. Представлення ----------
-- Картка тварини з повним шляхом у класифікаторі
CREATE OR REPLACE VIEW v_animal_card AS
WITH RECURSIVE path AS (
  SELECT id, parent_id, CAST(name AS CHAR(500)) AS full_path FROM taxon WHERE parent_id IS NULL
  UNION ALL
  SELECT t.id, t.parent_id, CONCAT(p.full_path, ' / ', t.name) FROM taxon t JOIN path p ON t.parent_id = p.id
)
SELECT a.id, a.name, t.name AS species, t.latin_name, p.full_path AS classification,
       r.name AS room, a.sex, a.birth_date,
       TIMESTAMPDIFF(MONTH, a.birth_date, CURDATE()) AS age_months,
       a.weight, a.color, a.status, m.name AS mother
FROM animal a
JOIN taxon t ON t.id = a.taxon_id
JOIN path  p ON p.id = a.taxon_id
JOIN room  r ON r.id = a.room_id
LEFT JOIN animal m ON m.id = a.mother_id;

-- Ефективні норми годування кожної тварини (норма найближчого предка в ієрархії)
CREATE OR REPLACE VIEW v_animal_feed_norm AS
WITH RECURSIVE anc AS (
  SELECT a.id AS animal_id, a.room_id, a.taxon_id AS cur, 0 AS depth
  FROM animal a WHERE a.status = 'утримується'
  UNION ALL
  SELECT anc.animal_id, anc.room_id, t.parent_id, anc.depth + 1
  FROM anc JOIN taxon t ON t.id = anc.cur WHERE t.parent_id IS NOT NULL
), cand AS (
  SELECT anc.animal_id, anc.room_id, fn.feed_id, fn.daily_qty,
         ROW_NUMBER() OVER (PARTITION BY anc.animal_id, fn.feed_id ORDER BY anc.depth) AS rn
  FROM anc JOIN feed_norm fn ON fn.taxon_id = anc.cur
)
SELECT animal_id, room_id, feed_id, daily_qty FROM cand WHERE rn = 1;

-- Ефективний регламент робіт для кожної тварини
CREATE OR REPLACE VIEW v_animal_work_norm AS
WITH RECURSIVE anc AS (
  SELECT a.id AS animal_id, a.room_id, a.taxon_id AS cur, 0 AS depth
  FROM animal a WHERE a.status = 'утримується'
  UNION ALL
  SELECT anc.animal_id, anc.room_id, t.parent_id, anc.depth + 1
  FROM anc JOIN taxon t ON t.id = anc.cur WHERE t.parent_id IS NOT NULL
), cand AS (
  SELECT anc.animal_id, anc.room_id, wn.work_type_id, wn.period_days,
         ROW_NUMBER() OVER (PARTITION BY anc.animal_id, wn.work_type_id ORDER BY anc.depth) AS rn
  FROM anc JOIN work_norm wn ON wn.taxon_id = anc.cur
)
SELECT animal_id, room_id, work_type_id, period_days FROM cand WHERE rn = 1;

-- Поточні залишки кормів і добова потреба
CREATE OR REPLACE VIEW v_feed_stock AS
SELECT f.id, f.name, f.feed_type, f.unit, f.price, f.stock_qty, f.min_stock,
       ROUND(COALESCE(SUM(n.daily_qty), 0), 3) AS daily_need,
       CASE WHEN COALESCE(SUM(n.daily_qty), 0) = 0 THEN NULL
            ELSE FLOOR(f.stock_qty / SUM(n.daily_qty)) END AS days_left
FROM feed f LEFT JOIN v_animal_feed_norm n ON n.feed_id = f.id
GROUP BY f.id, f.name, f.feed_type, f.unit, f.price, f.stock_qty, f.min_stock;

-- Заповненість приміщень
CREATE OR REPLACE VIEW v_room_occupancy AS
SELECT r.id, r.name, r.room_type, r.capacity, r.animal_count,
       ROUND(r.animal_count / r.capacity * 100, 1) AS fill_percent
FROM room r;

-- ---------- 3. Індекси ----------
ALTER TABLE animal    ADD INDEX ix_animal_name (name);
ALTER TABLE animal    ADD INDEX ix_animal_status_taxon (status, taxon_id);
ALTER TABLE work_log  ADD INDEX ix_work_log_last (animal_id, work_type_id, performed_at);
ALTER TABLE feeding   ADD INDEX ix_feeding_date (fed_at);
ALTER TABLE feed_receipt ADD INDEX ix_receipt_date (receipt_date);
ALTER TABLE employee  ADD INDEX ix_employee_name (full_name);

-- ---------- 4. Журнал змін залишків кормів ----------
DROP TABLE IF EXISTS feed_stock_log;
CREATE TABLE feed_stock_log (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  feed_id    SMALLINT UNSIGNED NOT NULL,
  old_qty    DECIMAL(10,2) NULL,
  new_qty    DECIMAL(10,2) NOT NULL,
  reason     VARCHAR(50) NOT NULL,
  db_user    VARCHAR(100) NOT NULL,
  logged_at  DATETIME NOT NULL,
  PRIMARY KEY (id),
  KEY ix_feed_stock_log (feed_id, logged_at),
  CONSTRAINT fk_feed_stock_log_feed FOREIGN KEY (feed_id) REFERENCES feed (id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;
