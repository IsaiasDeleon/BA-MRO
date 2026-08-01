-- Ejecutar después de 002_normalized_cart_and_wishlist.sql.
-- La migración es repetible: INSERT IGNORE evita duplicados.

DELIMITER $$

DROP PROCEDURE IF EXISTS migrate_legacy_cart$$
CREATE PROCEDURE migrate_legacy_cart()
BEGIN
  DECLARE finished INT DEFAULT 0;
  DECLARE current_user INT;
  DECLARE csv_values TEXT;
  DECLARE current_value VARCHAR(64);
  DECLARE source_cursor CURSOR FOR
    SELECT idUsuario, IdArticulos FROM carrito;
  DECLARE CONTINUE HANDLER FOR NOT FOUND SET finished = 1;

  OPEN source_cursor;
  source_loop: LOOP
    FETCH source_cursor INTO current_user, csv_values;
    IF finished = 1 THEN
      LEAVE source_loop;
    END IF;

    SET csv_values = TRIM(BOTH ',' FROM COALESCE(csv_values, ''));
    WHILE csv_values <> '' DO
      SET current_value = TRIM(SUBSTRING_INDEX(csv_values, ',', 1));
      IF current_value REGEXP '^[0-9]+$' AND CAST(current_value AS UNSIGNED) > 0 THEN
        INSERT IGNORE INTO carrito_items (usuario_id, articulo_id)
        SELECT current_user, id
        FROM articulos
        WHERE id = CAST(current_value AS UNSIGNED);
      END IF;

      IF LOCATE(',', csv_values) = 0 THEN
        SET csv_values = '';
      ELSE
        SET csv_values = SUBSTRING(csv_values, LOCATE(',', csv_values) + 1);
      END IF;
    END WHILE;
  END LOOP;
  CLOSE source_cursor;
END$$

DROP PROCEDURE IF EXISTS migrate_legacy_favorites$$
CREATE PROCEDURE migrate_legacy_favorites()
BEGIN
  DECLARE finished INT DEFAULT 0;
  DECLARE current_user INT;
  DECLARE csv_values TEXT;
  DECLARE current_value VARCHAR(64);
  DECLARE source_cursor CURSOR FOR
    SELECT idUsuario, IdArticulos FROM gustosarticulos;
  DECLARE CONTINUE HANDLER FOR NOT FOUND SET finished = 1;

  OPEN source_cursor;
  source_loop: LOOP
    FETCH source_cursor INTO current_user, csv_values;
    IF finished = 1 THEN
      LEAVE source_loop;
    END IF;

    SET csv_values = TRIM(BOTH ',' FROM COALESCE(csv_values, ''));
    WHILE csv_values <> '' DO
      SET current_value = TRIM(SUBSTRING_INDEX(csv_values, ',', 1));
      IF current_value REGEXP '^[0-9]+$' AND CAST(current_value AS UNSIGNED) > 0 THEN
        INSERT IGNORE INTO favoritos (usuario_id, articulo_id)
        SELECT current_user, id
        FROM articulos
        WHERE id = CAST(current_value AS UNSIGNED);
      END IF;

      IF LOCATE(',', csv_values) = 0 THEN
        SET csv_values = '';
      ELSE
        SET csv_values = SUBSTRING(csv_values, LOCATE(',', csv_values) + 1);
      END IF;
    END WHILE;
  END LOOP;
  CLOSE source_cursor;
END$$

DELIMITER ;

CALL migrate_legacy_cart();
CALL migrate_legacy_favorites();
DROP PROCEDURE IF EXISTS migrate_legacy_cart;
DROP PROCEDURE IF EXISTS migrate_legacy_favorites;
