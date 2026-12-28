CREATE TABLE IF NOT EXISTS basvuru_takip (
    basvuru_id INT PRIMARY KEY,
    kod_ozeti CHAR(64) NOT NULL UNIQUE,
    FOREIGN KEY (basvuru_id) REFERENCES basvurular(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
