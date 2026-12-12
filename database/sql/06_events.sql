USE zoofarm;
SET GLOBAL event_scheduler = ON;

DROP TABLE IF EXISTS stock_alert;
CREATE TABLE stock_alert (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  feed_id    SMALLINT UNSIGNED NOT NULL,
  stock_qty  DECIMAL(10,2) NOT NULL,
  days_left  INT NULL,
  created_at DATETIME NOT NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_stock_alert_feed FOREIGN KEY (feed_id) REFERENCES feed (id) ON DELETE CASCADE
) ENGINE=InnoDB;

DELIMITER $$
-- Щоденна перевірка: корми, яких вистачить менше ніж на 7 днів
DROP EVENT IF EXISTS ev_low_stock_check $$
CREATE EVENT ev_low_stock_check
ON SCHEDULE EVERY 1 DAY STARTS (CURDATE() + INTERVAL 1 DAY + INTERVAL 6 HOUR)
DO
BEGIN
  INSERT INTO stock_alert (feed_id, stock_qty, days_left, created_at)
  SELECT id, stock_qty, days_left, NOW() FROM v_feed_stock
  WHERE days_left < 7 OR stock_qty < min_stock;
END $$

-- Щоденний знімок залишків у журнал
DROP EVENT IF EXISTS ev_daily_stock_snapshot $$
CREATE EVENT ev_daily_stock_snapshot
ON SCHEDULE EVERY 1 DAY STARTS (CURDATE() + INTERVAL 1 DAY + INTERVAL 23 HOUR + INTERVAL 55 MINUTE)
DO
  INSERT INTO feed_stock_log (feed_id, old_qty, new_qty, reason, db_user, logged_at)
  SELECT id, NULL, stock_qty, 'щоденний знімок', 'event_scheduler', NOW() FROM feed $$

-- Щомісячне очищення журналів, старших за 1 рік
DROP EVENT IF EXISTS ev_cleanup_logs $$
CREATE EVENT ev_cleanup_logs
ON SCHEDULE EVERY 1 MONTH STARTS (LAST_DAY(CURDATE()) + INTERVAL 1 DAY + INTERVAL 3 HOUR)
DO
BEGIN
  DELETE FROM feed_stock_log WHERE logged_at < NOW() - INTERVAL 1 YEAR;
  DELETE FROM stock_alert   WHERE created_at < NOW() - INTERVAL 1 YEAR;
END $$
DELIMITER ;
