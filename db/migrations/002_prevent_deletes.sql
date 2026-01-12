-- Triggers to prevent hard deletes on core tables (raise error)
DELIMITER $$
CREATE TRIGGER prevent_delete_families BEFORE DELETE ON families
FOR EACH ROW
BEGIN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'DELETE prohibited: append-only policy';
END$$

CREATE TRIGGER prevent_delete_persons BEFORE DELETE ON persons
FOR EACH ROW
BEGIN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'DELETE prohibited: append-only policy';
END$$

CREATE TRIGGER prevent_delete_relationships BEFORE DELETE ON relationships
FOR EACH ROW
BEGIN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'DELETE prohibited: append-only policy';
END$$

CREATE TRIGGER prevent_delete_events BEFORE DELETE ON events
FOR EACH ROW
BEGIN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'DELETE prohibited: append-only policy';
END$$

DELIMITER ;
