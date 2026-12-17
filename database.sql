-- Skema tambahan untuk website HMI
-- Database yang dipakai config.php: hmi
-- Import lewat phpMyAdmin / mysql -uroot hmi < database.sql

CREATE TABLE IF NOT EXISTS profil (
  id INT(11) NOT NULL AUTO_INCREMENT,
  user_id INT(11) NOT NULL DEFAULT 0,
  nama VARCHAR(100) NOT NULL,
  nim VARCHAR(50) DEFAULT NULL,
  alamat TEXT,
  foto VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Opsional, dipakai kalau halaman kelola sudah diisi:
-- CREATE TABLE IF NOT EXISTS kader (
--   id INT(11) NOT NULL AUTO_INCREMENT,
--   nama VARCHAR(100) NOT NULL,
--   nim VARCHAR(50) DEFAULT NULL,
--   jabatan VARCHAR(100) DEFAULT NULL,
--   PRIMARY KEY (id)
-- ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
