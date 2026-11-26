CREATE TABLE IF NOT EXISTS gambar_ayat (
    id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    referensi VARCHAR(50) NOT NULL,
    gambar VARCHAR(255) NOT NULL,
    tanggal_dibuat DATE NOT NULL,
    PRIMARY KEY (id),
    KEY idx_gambar_ayat_tanggal (tanggal_dibuat),
    KEY idx_gambar_ayat_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS peta (
    id INT NOT NULL AUTO_INCREMENT,
    nama_event VARCHAR(255) NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_peta_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
