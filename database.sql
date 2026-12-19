DROP DATABASE IF EXISTS UTS_PBD_148;
CREATE DATABASE UTS_PBD_148 CHARACTER SET utf8mb4;
USE UTS_PBD_148;

-- ---------------------------------------------------------------------
-- 1. TABEL
-- ---------------------------------------------------------------------
CREATE TABLE satuan (
    idsatuan    INT PRIMARY KEY,
    nama_satuan VARCHAR(45) NOT NULL,
    status      TINYINT
);

CREATE TABLE role (
    idrole    INT PRIMARY KEY,
    nama_role VARCHAR(100) NOT NULL
);

CREATE TABLE vendor (
    idvendor    INT PRIMARY KEY,
    nama_vendor VARCHAR(100) NOT NULL,
    badan_hukum CHAR(1),
    status      CHAR(1)
);

CREATE TABLE barang (
    idbarang INT PRIMARY KEY,
    jenis    CHAR(1) NOT NULL,
    nama     VARCHAR(45) NOT NULL,
    idsatuan INT,
    status   TINYINT NOT NULL,
    harga    INT,
    FOREIGN KEY (idsatuan) REFERENCES satuan (idsatuan)
);

CREATE TABLE user (
    iduser   INT PRIMARY KEY,
    username VARCHAR(45) NOT NULL,
    password VARCHAR(100) NOT NULL,
    idrole   INT,
    FOREIGN KEY (idrole) REFERENCES role (idrole)
);

CREATE TABLE pengadaan (
    idpengadaan     BIGINT PRIMARY KEY,
    timestamp       TIMESTAMP NULL,
    user_iduser     INT,
    status          CHAR(1),
    vendor_idvendor INT,
    subtotal_nilai  INT,
    ppn             INT,
    total_nilai     INT NOT NULL,
    FOREIGN KEY (user_iduser)     REFERENCES user (iduser),
    FOREIGN KEY (vendor_idvendor) REFERENCES vendor (idvendor)
);

CREATE TABLE detail_pengadaan (
    iddetail_pengadaan BIGINT PRIMARY KEY,
    harga_satuan       INT NOT NULL,
    jumlah             INT NOT NULL,
    sub_total          INT,
    idbarang           INT,
    idpengadaan        BIGINT,
    FOREIGN KEY (idbarang)    REFERENCES barang (idbarang),
    FOREIGN KEY (idpengadaan) REFERENCES pengadaan (idpengadaan)
);

CREATE TABLE penerimaan (
    idpenerimaan BIGINT PRIMARY KEY,
    created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status       CHAR(1),
    idpengadaan  BIGINT,
    iduser       INT,
    FOREIGN KEY (idpengadaan) REFERENCES pengadaan (idpengadaan),
    FOREIGN KEY (iduser)      REFERENCES user (iduser)
);

CREATE TABLE margin_penjualan (
    idmargin_penjualan INT PRIMARY KEY,
    created_at         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    persen             DOUBLE NOT NULL,
    status             TINYINT NOT NULL,
    iduser             INT,
    updated_at         TIMESTAMP NULL,
    FOREIGN KEY (iduser) REFERENCES user (iduser)
);

CREATE TABLE kartu_stok (
    idkartu_stok    BIGINT AUTO_INCREMENT PRIMARY KEY,
    jenis_transaksi CHAR(1) NOT NULL,
    masuk           INT,
    keluar          INT,
    stock           INT,
    created_at      TIMESTAMP NULL,
    idtransaksi     BIGINT,
    idbarang        INT,
    FOREIGN KEY (idbarang) REFERENCES barang (idbarang)
);

CREATE TABLE penjualan (
    idpenjualan        INT PRIMARY KEY,
    created_at         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    subtotal_nilai     INT,
    ppn                INT,
    total_nilai        INT NOT NULL,
    iduser             INT,
    idmargin_penjualan INT,
    FOREIGN KEY (iduser)             REFERENCES user (iduser),
    FOREIGN KEY (idmargin_penjualan) REFERENCES margin_penjualan (idmargin_penjualan)
);

CREATE TABLE detail_penerimaan (
    iddetail_penerimaan BIGINT PRIMARY KEY,
    idpenerimaan        BIGINT,
    barang_idbarang     INT,
    jumlah_terima       INT NOT NULL,
    harga_satuan_terima INT NOT NULL,
    sub_total_terima    INT,
    FOREIGN KEY (idpenerimaan)    REFERENCES penerimaan (idpenerimaan),
    FOREIGN KEY (barang_idbarang) REFERENCES barang (idbarang)
);

CREATE TABLE detail_penjualan (
    iddetail_penjualan    BIGINT PRIMARY KEY,
    harga_satuan          INT NOT NULL,
    jumlah                INT NOT NULL,
    subtotal              INT,
    penjualan_idpenjualan INT,
    idbarang              INT,
    FOREIGN KEY (penjualan_idpenjualan) REFERENCES penjualan (idpenjualan),
    FOREIGN KEY (idbarang)              REFERENCES barang (idbarang)
);

CREATE TABLE retur (
    idretur      BIGINT PRIMARY KEY,
    created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    idpenerimaan BIGINT,
    iduser       INT,
    FOREIGN KEY (idpenerimaan) REFERENCES penerimaan (idpenerimaan),
    FOREIGN KEY (iduser)       REFERENCES user (iduser)
);

CREATE TABLE detail_retur (
    iddetail_retur      INT PRIMARY KEY,
    jumlah              INT,
    alasan              VARCHAR(200),
    idretur             BIGINT,
    iddetail_penerimaan BIGINT,
    FOREIGN KEY (idretur)             REFERENCES retur (idretur),
    FOREIGN KEY (iddetail_penerimaan) REFERENCES detail_penerimaan (iddetail_penerimaan)
);

-- ---------------------------------------------------------------------
-- 2. DATA MASTER
-- ---------------------------------------------------------------------
INSERT INTO satuan (idsatuan, nama_satuan, status) VALUES
(1, 'Pcs', 1), (2, 'Kotak', 1), (3, 'Lusin', 1), (4, 'Box', 1), (5, 'Kg', 1);

INSERT INTO role (idrole, nama_role) VALUES
(1, 'Super Admin'), (2, 'Staff'), (3, 'Kasir'), (4, 'Gudang'), (5, 'Manager');

INSERT INTO vendor (idvendor, nama_vendor, badan_hukum, status) VALUES
(111, 'PT Sumber Makmur',   'P', '1'),
(222, 'CV Jaya Abadi',      'C', '1'),
(333, 'PT Maju Bersama',    'P', '1'),
(444, 'CV Berkah Sentosa',  'C', '1'),
(555, 'PT Indo Supply',     'P', '1');

INSERT INTO barang (idbarang, jenis, nama, idsatuan, status, harga) VALUES
(1001, 'M', 'Pasir',      5, 1, 12000),
(1002, 'M', 'Paku',       1, 0,   500),
(1003, 'M', 'Batu Bata',  1, 1,  2000),
(1004, 'M', 'Semen',      5, 0, 15000);

INSERT INTO user (iduser, username, password, idrole) VALUES
(1, 'superadmin', 'superadmin',     1),
(2, 'kasir',      'passkasir',      3),
(3, 'gudang',     'passgudang',     4),
(4, 'manager',    'passmanager',    5),
(5, 'staff',      'passstaff',      2);

INSERT INTO margin_penjualan
(idmargin_penjualan, created_at, persen, status, iduser, updated_at) VALUES
(1, '2026-10-01 08:00:00', 10, 1, 4, '2026-10-01 08:00:00'),
(2, '2026-10-02 08:00:00', 15, 1, 4, '2026-10-02 08:00:00');

-- ---------------------------------------------------------------------
-- 3. VIEW TABEL MASTER
-- ---------------------------------------------------------------------
CREATE OR REPLACE VIEW v_satuan AS
SELECT idsatuan AS 'NO',
       nama_satuan AS 'NAMA SATUAN',
       CASE WHEN status = 1 THEN 'Aktif' ELSE 'Nonaktif' END AS 'STATUS'
FROM satuan;

CREATE OR REPLACE VIEW v_role AS
SELECT idrole AS 'NO', nama_role AS 'NAMA ROLE'
FROM role;

CREATE OR REPLACE VIEW v_vendor AS
SELECT idvendor AS 'NO',
       nama_vendor AS 'NAMA VENDOR',
       CASE WHEN badan_hukum = 'P' THEN 'PT'
            WHEN badan_hukum = 'C' THEN 'CV'
            ELSE 'Lainnya' END AS 'BADAN HUKUM',
       CASE WHEN status = '1' THEN 'Aktif' ELSE 'Nonaktif' END AS 'STATUS'
FROM vendor;

CREATE OR REPLACE VIEW v_barang AS
SELECT b.idbarang AS 'NO',
       b.jenis AS 'JENIS',
       b.nama AS 'NAMA BARANG',
       s.nama_satuan AS 'NAMA SATUAN',
       b.harga AS 'HARGA',
       CASE WHEN b.status = 1 THEN 'Aktif' ELSE 'Nonaktif' END AS 'STATUS'
FROM barang b
LEFT JOIN satuan s ON b.idsatuan = s.idsatuan;

CREATE OR REPLACE VIEW v_user AS
SELECT u.iduser AS 'NO',
       u.username AS 'USERNAME',
       u.password AS 'PASSWORD',
       r.nama_role AS 'ROLE'
FROM user u
LEFT JOIN role r ON u.idrole = r.idrole;

CREATE OR REPLACE VIEW v_margin_penjualan AS
SELECT m.idmargin_penjualan AS 'NO',
       m.persen AS 'PERSEN',
       CASE WHEN m.status = 1 THEN 'Aktif' ELSE 'Nonaktif' END AS 'STATUS',
       u.username AS 'DIBUAT OLEH',
       m.created_at AS 'DIBUAT',
       m.updated_at AS 'DIUBAH'
FROM margin_penjualan m
LEFT JOIN user u ON m.iduser = u.iduser;

-- ---------------------------------------------------------------------
-- 4. FUNCTIONS (2)
-- ---------------------------------------------------------------------
DELIMITER //

DROP FUNCTION IF EXISTS hitung_stok //
CREATE FUNCTION hitung_stok(id_barang INT)
RETURNS INT
NOT DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE total_masuk  INT DEFAULT 0;
    DECLARE total_keluar INT DEFAULT 0;

    SELECT COALESCE(SUM(masuk), 0)  INTO total_masuk
    FROM kartu_stok WHERE idbarang = id_barang;

    SELECT COALESCE(SUM(keluar), 0) INTO total_keluar
    FROM kartu_stok WHERE idbarang = id_barang;

    RETURN total_masuk - total_keluar;
END //

DROP FUNCTION IF EXISTS hitung_harga_jual //
CREATE FUNCTION hitung_harga_jual(p_idbarang INT)
RETURNS INT
NOT DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_harga  INT    DEFAULT 0;
    DECLARE v_persen DOUBLE DEFAULT 0;

    SELECT COALESCE(harga, 0)
    INTO v_harga
    FROM barang
    WHERE idbarang = p_idbarang;

    SELECT COALESCE(persen, 0)
    INTO v_persen
    FROM margin_penjualan
    WHERE status = 1
    ORDER BY created_at DESC, idmargin_penjualan DESC
    LIMIT 1;

    RETURN ROUND(v_harga * (1 + v_persen / 100));
END //

-- ---------------------------------------------------------------------
-- 5. STORED PROCEDURES (4)
-- ---------------------------------------------------------------------
DROP PROCEDURE IF EXISTS cekStokBarang //
CREATE PROCEDURE cekStokBarang(IN p_idbarang INT)
BEGIN
    SELECT p_idbarang AS idbarang,
           hitung_stok(p_idbarang) AS stok_tersedia;
END //

DROP PROCEDURE IF EXISTS tambahVendor //
CREATE PROCEDURE tambahVendor(
    IN p_idvendor     INT,
    IN p_nama_vendor  VARCHAR(100),
    IN p_badan_hukum  CHAR(1),
    IN p_status       CHAR(1)
)
BEGIN
    INSERT INTO vendor (idvendor, nama_vendor, badan_hukum, status)
    VALUES (p_idvendor, p_nama_vendor, p_badan_hukum, p_status);
END //

DROP PROCEDURE IF EXISTS sp_tambah_detail_pengadaan //
CREATE PROCEDURE sp_tambah_detail_pengadaan(
    IN p_idpengadaan BIGINT,
    IN p_idbarang    INT,
    IN p_jumlah      INT
)
BEGIN
    DECLARE v_harga    INT;
    DECLARE v_iddetail BIGINT;
    DECLARE v_subtotal INT;
    DECLARE v_ppn      INT;

    IF p_jumlah IS NULL OR p_jumlah <= 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Jumlah harus lebih dari 0';
    END IF;

    SELECT harga INTO v_harga
    FROM barang
    WHERE idbarang = p_idbarang AND status = 1;

    IF v_harga IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Barang tidak ditemukan atau tidak aktif';
    END IF;

    SELECT COALESCE(MAX(iddetail_pengadaan), 0) + 1 INTO v_iddetail
    FROM detail_pengadaan;

    INSERT INTO detail_pengadaan
        (iddetail_pengadaan, harga_satuan, jumlah, sub_total, idbarang, idpengadaan)
    VALUES
        (v_iddetail, v_harga, p_jumlah, v_harga * p_jumlah, p_idbarang, p_idpengadaan);

    SELECT COALESCE(SUM(sub_total), 0) INTO v_subtotal
    FROM detail_pengadaan
    WHERE idpengadaan = p_idpengadaan;

    SET v_ppn = ROUND(v_subtotal * 0.11);

    UPDATE pengadaan
    SET subtotal_nilai = v_subtotal,
        ppn            = v_ppn,
        total_nilai    = v_subtotal + v_ppn
    WHERE idpengadaan = p_idpengadaan;
END //

DROP PROCEDURE IF EXISTS sp_tambah_penjualan //
CREATE PROCEDURE sp_tambah_penjualan(
    IN p_iduser   INT,
    IN p_idbarang INT,
    IN p_jumlah   INT
)
BEGIN
    DECLARE v_status      TINYINT;
    DECLARE v_idmargin    INT;
    DECLARE v_idpenjualan INT;
    DECLARE v_iddetail    BIGINT;
    DECLARE v_harga       INT;
    DECLARE v_subtotal    INT;
    DECLARE v_ppn         INT;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    IF p_jumlah IS NULL OR p_jumlah <= 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Jumlah harus lebih dari 0';
    END IF;

    SELECT status INTO v_status
    FROM barang
    WHERE idbarang = p_idbarang;

    IF v_status IS NULL OR v_status <> 1 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Barang tidak ditemukan atau nonaktif';
    END IF;

    IF hitung_stok(p_idbarang) < p_jumlah THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Stok tidak mencukupi';
    END IF;

    SELECT idmargin_penjualan INTO v_idmargin
    FROM margin_penjualan
    WHERE status = 1
    ORDER BY created_at DESC, idmargin_penjualan DESC
    LIMIT 1;

    IF v_idmargin IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Tidak ada margin penjualan aktif';
    END IF;

    SET v_harga    = hitung_harga_jual(p_idbarang);
    SET v_subtotal = v_harga * p_jumlah;
    SET v_ppn      = ROUND(v_subtotal * 0.11);

    START TRANSACTION;

        SELECT COALESCE(MAX(idpenjualan), 0) + 1 INTO v_idpenjualan FROM penjualan;
        SELECT COALESCE(MAX(iddetail_penjualan), 0) + 1 INTO v_iddetail FROM detail_penjualan;

        INSERT INTO penjualan
            (idpenjualan, created_at, subtotal_nilai, ppn, total_nilai, iduser, idmargin_penjualan)
        VALUES
            (v_idpenjualan, NOW(), v_subtotal, v_ppn, v_subtotal + v_ppn, p_iduser, v_idmargin);

        INSERT INTO detail_penjualan
            (iddetail_penjualan, harga_satuan, jumlah, subtotal, penjualan_idpenjualan, idbarang)
        VALUES
            (v_iddetail, v_harga, p_jumlah, v_subtotal, v_idpenjualan, p_idbarang);

    COMMIT;

    SELECT
        v_idpenjualan      AS idpenjualan,
        p_idbarang         AS idbarang,
        v_harga            AS harga_satuan,
        p_jumlah           AS jumlah,
        v_subtotal         AS subtotal,
        v_ppn              AS ppn,
        v_subtotal + v_ppn AS total_nilai;
END //

-- ---------------------------------------------------------------------
-- 6. TRIGGERS (5)
-- ---------------------------------------------------------------------
DROP TRIGGER IF EXISTS after_detailpenerimaan_insert //
CREATE TRIGGER after_detailpenerimaan_insert
AFTER INSERT ON detail_penerimaan
FOR EACH ROW
BEGIN
    DECLARE stok_sebelum INT DEFAULT 0;

    SET stok_sebelum = hitung_stok(NEW.barang_idbarang);

    INSERT INTO kartu_stok
        (jenis_transaksi, masuk, keluar, stock, created_at, idtransaksi, idbarang)
    VALUES
        ('M', NEW.jumlah_terima, 0, stok_sebelum + NEW.jumlah_terima,
         NOW(), NEW.idpenerimaan, NEW.barang_idbarang);
END //

DROP TRIGGER IF EXISTS trg_penjualan_validasi_stok //
CREATE TRIGGER trg_penjualan_validasi_stok
BEFORE INSERT ON detail_penjualan
FOR EACH ROW
BEGIN
    IF NEW.jumlah IS NULL OR NEW.jumlah <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Jumlah harus lebih dari 0';
    END IF;

    IF hitung_stok(NEW.idbarang) < NEW.jumlah THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stok tidak mencukupi';
    END IF;
END //

DROP TRIGGER IF EXISTS after_detailpenjualan_insert //
CREATE TRIGGER after_detailpenjualan_insert
AFTER INSERT ON detail_penjualan
FOR EACH ROW
BEGIN
    DECLARE stok_sebelum INT DEFAULT 0;

    SET stok_sebelum = hitung_stok(NEW.idbarang);

    INSERT INTO kartu_stok
        (jenis_transaksi, masuk, keluar, stock, created_at, idtransaksi, idbarang)
    VALUES
        ('K', 0, NEW.jumlah, stok_sebelum - NEW.jumlah,
         NOW(), NEW.penjualan_idpenjualan, NEW.idbarang);
END //

DROP TRIGGER IF EXISTS trg_retur_validasi //
CREATE TRIGGER trg_retur_validasi
BEFORE INSERT ON detail_retur
FOR EACH ROW
BEGIN
    DECLARE v_terima           INT;
    DECLARE v_idbarang         INT;
    DECLARE v_idpenerimaan_dp  BIGINT;
    DECLARE v_idpenerimaan_ret BIGINT;
    DECLARE v_sudah_retur      INT;

    IF NEW.jumlah IS NULL OR NEW.jumlah <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Jumlah retur harus lebih dari 0';
    END IF;

    SELECT jumlah_terima, barang_idbarang, idpenerimaan
    INTO v_terima, v_idbarang, v_idpenerimaan_dp
    FROM detail_penerimaan
    WHERE iddetail_penerimaan = NEW.iddetail_penerimaan;

    IF v_terima IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Detail penerimaan tidak ditemukan';
    END IF;

    SELECT idpenerimaan INTO v_idpenerimaan_ret
    FROM retur
    WHERE idretur = NEW.idretur;

    IF v_idpenerimaan_ret IS NULL OR v_idpenerimaan_ret <> v_idpenerimaan_dp THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Detail penerimaan tidak sesuai dengan nomor penerimaan retur';
    END IF;

    SELECT COALESCE(SUM(jumlah), 0) INTO v_sudah_retur
    FROM detail_retur
    WHERE iddetail_penerimaan = NEW.iddetail_penerimaan;

    IF v_sudah_retur + NEW.jumlah > v_terima THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Jumlah retur melebihi jumlah yang diterima';
    END IF;

    IF hitung_stok(v_idbarang) < NEW.jumlah THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stok tidak cukup untuk retur';
    END IF;
END //

DROP TRIGGER IF EXISTS trg_retur_kurangi_stok //
CREATE TRIGGER trg_retur_kurangi_stok
AFTER INSERT ON detail_retur
FOR EACH ROW
BEGIN
    DECLARE v_idbarang   INT;
    DECLARE stok_sebelum INT DEFAULT 0;

    SELECT barang_idbarang INTO v_idbarang
    FROM detail_penerimaan
    WHERE iddetail_penerimaan = NEW.iddetail_penerimaan;

    SET stok_sebelum = hitung_stok(v_idbarang);

    INSERT INTO kartu_stok
        (jenis_transaksi, masuk, keluar, stock, created_at, idtransaksi, idbarang)
    VALUES
        ('R', 0, NEW.jumlah, stok_sebelum - NEW.jumlah,
         NOW(), NEW.idretur, v_idbarang);
END //

DELIMITER ;

-- ---------------------------------------------------------------------
-- 7. DATA TRANSAKSI CONTOH (pengadaan & penerimaan)
-- ---------------------------------------------------------------------
INSERT INTO pengadaan
(idpengadaan, timestamp, user_iduser, status, vendor_idvendor, subtotal_nilai, ppn, total_nilai) VALUES
(202601, '2026-11-01 09:00:00', 4, 'P', 111,  70000,  7700,  77700),
(202602, '2026-11-02 10:00:00', 4, 'P', 222, 250000, 27500, 277500);

INSERT INTO detail_pengadaan
(iddetail_pengadaan, harga_satuan, jumlah, sub_total, idbarang, idpengadaan) VALUES
(1, 12000,  5,  60000, 1001, 202601),
(2,   500, 20,  10000, 1002, 202601),
(3,  2000, 50, 100000, 1003, 202602),
(4, 15000, 10, 150000, 1004, 202602);

INSERT INTO penerimaan (idpenerimaan, created_at, status, idpengadaan, iduser) VALUES
(303001, '2026-11-03 08:00:00', 'S', 202601, 3),
(303002, '2026-11-04 08:00:00', 'S', 202602, 3);

INSERT INTO detail_penerimaan
(iddetail_penerimaan, idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima) VALUES
(404001, 303001, 1001,  5, 12000,  60000),
(404002, 303001, 1002, 20,   500,  10000),
(404003, 303002, 1003, 50,  2000, 100000);
