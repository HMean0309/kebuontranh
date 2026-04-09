-- Add Quantity and Cost Price to Product table
ALTER TABLE tranh ADD COLUMN IF NOT EXISTS soluong INT DEFAULT 0;
ALTER TABLE tranh ADD COLUMN IF NOT EXISTS gia_von DECIMAL(16,5) DEFAULT 0;
ALTER TABLE tranh ADD COLUMN IF NOT EXISTS loinhuan DECIMAL(5,2) DEFAULT 20;

-- Create Import Slip table
CREATE TABLE IF NOT EXISTS phieunhap (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ngaynhap TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_admin INT,
    tongtien DECIMAL(16,5) DEFAULT 0,
    ghichu TEXT,
    FOREIGN KEY (id_admin) REFERENCES taikhoan(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Create Import Detail table
CREATE TABLE IF NOT EXISTS ctphieunhap (
    idphieunhap INT,
    idtranh INT,
    soluong INT,
    gianhap DECIMAL(16,5),
    PRIMARY KEY (idphieunhap, idtranh),
    FOREIGN KEY (idphieunhap) REFERENCES phieunhap(id),
    FOREIGN KEY (idtranh) REFERENCES tranh(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Product category table (dynamic category management)
CREATE TABLE IF NOT EXISTS loai_sanpham (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten VARCHAR(255) NOT NULL UNIQUE,
    mota TEXT NULL,
    trangthai TINYINT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Migrate existing category values from tranh.loai into loai_sanpham
INSERT IGNORE INTO loai_sanpham (ten)
SELECT DISTINCT loai
FROM tranh
WHERE loai IS NOT NULL AND loai <> '';

-- Normalize category relation on product table
ALTER TABLE tranh ADD COLUMN IF NOT EXISTS loai_id INT NULL;
SET @idx_exists := (
    SELECT COUNT(1)
    FROM information_schema.statistics
    WHERE table_schema = DATABASE()
      AND table_name = 'tranh'
      AND index_name = 'idx_tranh_loai_id'
);
SET @idx_sql := IF(@idx_exists = 0, 'CREATE INDEX idx_tranh_loai_id ON tranh(loai_id)', 'SELECT 1');
PREPARE idx_stmt FROM @idx_sql;
EXECUTE idx_stmt;
DEALLOCATE PREPARE idx_stmt;

-- Backfill loai_id from existing loai text
UPDATE tranh t
JOIN loai_sanpham l ON l.ten = t.loai
SET t.loai_id = l.id
WHERE t.loai_id IS NULL;

-- Optional FK (keeps compatibility because loai_id is nullable)
SET @fk_exists := (
    SELECT COUNT(1)
    FROM information_schema.table_constraints
    WHERE constraint_schema = DATABASE()
      AND table_name = 'tranh'
      AND constraint_name = 'fk_tranh_loai'
      AND constraint_type = 'FOREIGN KEY'
);
SET @fk_sql := IF(@fk_exists = 0,
    'ALTER TABLE tranh ADD CONSTRAINT fk_tranh_loai FOREIGN KEY (loai_id) REFERENCES loai_sanpham(id)',
    'SELECT 1');
PREPARE fk_stmt FROM @fk_sql;
EXECUTE fk_stmt;
DEALLOCATE PREPARE fk_stmt;
