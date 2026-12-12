USE zoofarm;
DELIMITER $$

-- 1. Захист ієрархії класифікатора від циклів
DROP TRIGGER IF EXISTS taxon_BU $$
CREATE TRIGGER taxon_BU BEFORE UPDATE ON taxon
FOR EACH ROW
BEGIN
  DECLARE cur SMALLINT UNSIGNED;
  DECLARE steps INT DEFAULT 0;
  SET cur = NEW.parent_id;
  WHILE cur IS NOT NULL AND steps < 50 DO
    IF cur = NEW.id THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Цикл в ієрархії: таксон не може бути нащадком самого себе';
    END IF;
    SELECT parent_id INTO cur FROM taxon WHERE id = cur;
    SET steps = steps + 1;
  END WHILE;
END $$

-- 2. Тварину можна віднести лише до таксона рангу "вид"
DROP TRIGGER IF EXISTS animal_BI $$
CREATE TRIGGER animal_BI BEFORE INSERT ON animal
FOR EACH ROW
BEGIN
  DECLARE r VARCHAR(10);
  DECLARE cnt SMALLINT UNSIGNED;
  DECLARE cap SMALLINT UNSIGNED;
  SELECT taxon_rank INTO r FROM taxon WHERE id = NEW.taxon_id;
  IF r <> 'вид' THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Тварину можна віднести лише до таксона рангу "вид"';
  END IF;
  IF NEW.status = 'утримується' THEN
    SELECT animal_count, capacity INTO cnt, cap FROM room WHERE id = NEW.room_id;
    IF cnt >= cap THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Приміщення заповнене: перевищено місткість';
    END IF;
  END IF;
END $$

DROP TRIGGER IF EXISTS animal_BU $$
CREATE TRIGGER animal_BU BEFORE UPDATE ON animal
FOR EACH ROW
BEGIN
  DECLARE r VARCHAR(10);
  DECLARE cnt SMALLINT UNSIGNED;
  DECLARE cap SMALLINT UNSIGNED;
  IF NEW.taxon_id <> OLD.taxon_id THEN
    SELECT taxon_rank INTO r FROM taxon WHERE id = NEW.taxon_id;
    IF r <> 'вид' THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Тварину можна віднести лише до таксона рангу "вид"';
    END IF;
  END IF;
  IF NEW.status = 'утримується' AND (NEW.room_id <> OLD.room_id OR OLD.status <> 'утримується') THEN
    SELECT animal_count, capacity INTO cnt, cap FROM room WHERE id = NEW.room_id;
    IF cnt >= cap THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Приміщення заповнене: перевищено місткість';
    END IF;
  END IF;
END $$

-- 3. Підтримка денормалізованого лічильника room.animal_count
DROP TRIGGER IF EXISTS animal_AI $$
CREATE TRIGGER animal_AI AFTER INSERT ON animal
FOR EACH ROW
BEGIN
  IF NEW.status = 'утримується' THEN
    UPDATE room SET animal_count = animal_count + 1 WHERE id = NEW.room_id;
  END IF;
END $$

DROP TRIGGER IF EXISTS animal_AU $$
CREATE TRIGGER animal_AU AFTER UPDATE ON animal
FOR EACH ROW
BEGIN
  IF OLD.status = 'утримується' THEN
    UPDATE room SET animal_count = animal_count - 1 WHERE id = OLD.room_id;
  END IF;
  IF NEW.status = 'утримується' THEN
    UPDATE room SET animal_count = animal_count + 1 WHERE id = NEW.room_id;
  END IF;
END $$

DROP TRIGGER IF EXISTS animal_AD $$
CREATE TRIGGER animal_AD AFTER DELETE ON animal
FOR EACH ROW
BEGIN
  IF OLD.status = 'утримується' THEN
    UPDATE room SET animal_count = animal_count - 1 WHERE id = OLD.room_id;
  END IF;
END $$

-- 4. Надходження корму: сума накладної та збільшення залишку
DROP TRIGGER IF EXISTS feed_receipt_BI $$
CREATE TRIGGER feed_receipt_BI BEFORE INSERT ON feed_receipt
FOR EACH ROW
BEGIN
  SET NEW.total_sum = NEW.qty * NEW.price;
END $$

DROP TRIGGER IF EXISTS feed_receipt_BU $$
CREATE TRIGGER feed_receipt_BU BEFORE UPDATE ON feed_receipt
FOR EACH ROW
BEGIN
  SET NEW.total_sum = NEW.qty * NEW.price;
END $$

DROP TRIGGER IF EXISTS feed_receipt_AI $$
CREATE TRIGGER feed_receipt_AI AFTER INSERT ON feed_receipt
FOR EACH ROW
BEGIN
  UPDATE feed SET stock_qty = stock_qty + NEW.qty, price = NEW.price WHERE id = NEW.feed_id;
END $$

DROP TRIGGER IF EXISTS feed_receipt_AU $$
CREATE TRIGGER feed_receipt_AU AFTER UPDATE ON feed_receipt
FOR EACH ROW
BEGIN
  UPDATE feed SET stock_qty = stock_qty - OLD.qty WHERE id = OLD.feed_id;
  UPDATE feed SET stock_qty = stock_qty + NEW.qty WHERE id = NEW.feed_id;
END $$

DROP TRIGGER IF EXISTS feed_receipt_AD $$
CREATE TRIGGER feed_receipt_AD AFTER DELETE ON feed_receipt
FOR EACH ROW
BEGIN
  UPDATE feed SET stock_qty = stock_qty - OLD.qty WHERE id = OLD.feed_id;
END $$

-- 5. Видача корму: перевірка залишку та його зменшення
DROP TRIGGER IF EXISTS feeding_BI $$
CREATE TRIGGER feeding_BI BEFORE INSERT ON feeding
FOR EACH ROW
BEGIN
  DECLARE s DECIMAL(10,2);
  SELECT stock_qty INTO s FROM feed WHERE id = NEW.feed_id;
  IF s < NEW.qty THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Недостатньо корму на складі';
  END IF;
END $$

DROP TRIGGER IF EXISTS feeding_AI $$
CREATE TRIGGER feeding_AI AFTER INSERT ON feeding
FOR EACH ROW
BEGIN
  UPDATE feed SET stock_qty = stock_qty - NEW.qty WHERE id = NEW.feed_id;
END $$

DROP TRIGGER IF EXISTS feeding_AU $$
CREATE TRIGGER feeding_AU AFTER UPDATE ON feeding
FOR EACH ROW
BEGIN
  UPDATE feed SET stock_qty = stock_qty + OLD.qty WHERE id = OLD.feed_id;
  UPDATE feed SET stock_qty = stock_qty - NEW.qty WHERE id = NEW.feed_id;
END $$

DROP TRIGGER IF EXISTS feeding_AD $$
CREATE TRIGGER feeding_AD AFTER DELETE ON feeding
FOR EACH ROW
BEGIN
  UPDATE feed SET stock_qty = stock_qty + OLD.qty WHERE id = OLD.feed_id;
END $$

DELIMITER ;
