DROP TABLE if EXISTS detail_retur;
DROP TABLE if EXISTS detail_penerimaan;
DROP TABLE if EXISTS detail_pengadaan;
DROP TABLE if EXISTS detail_penjualan;
DROP TABLE if EXISTS retur;
DROP TABLE if EXISTS penerimaan;
DROP TABLE if EXISTS penjualan;
DROP TABLE if EXISTS pengadaan;
DROP TABLE if EXISTS kartu_stok;
DROP TABLE if EXISTS barang;
DROP TABLE if EXISTS margin_penjualan;
DROP TABLE if EXISTS user;
DROP TABLE if EXISTS satuan;
DROP TABLE if EXISTS vendor;
DROP TABLE if EXISTS role;


CREATE TABLE ROLE  (
	idrole 		INT NOT NULL,
	nama_role	VARCHAR(100) NOT NULL
); 
ALTER TABLE ROLE ADD CONSTRAINT pk_role PRIMARY KEY (idrole);

INSERT INTO role (idrole, nama_role) VALUES
(100, 'Super Admin'),
(101, 'Admin'); 


CREATE TABLE vendor (
	idvendor 			INT NOT NULL,
	nama_vendor 		VARCHAR(100) NOT NULL,
 	badan_hukum 		CHAR(1) NOT NULL, 
	status 				CHAR(1) NOT NULL
); 
ALTER TABLE vendor ADD CONSTRAINT pk_vendor PRIMARY KEY (idvendor);

INSERT INTO vendor (idvendor, nama_vendor, badan_hukum, status) VALUES
(201, 'PT Sumber Makmur Sejahtera', 'P', 1),
(202, 'CV Cahaya Abadi', 'C', 1),
(203, 'PT Indo Teknik Persada', 'P', 1),
(204, 'Firma Jaya Bersama', 'F', 0),
(205, 'Yayasan Harapan Bangsa', 'Y', 1);


CREATE TABLE satuan (
	idsatuan 			INT NOT NULL,
	nama_satuan 		VARCHAR(45) NOT NULL, 
	status 				TINYINT NOT NULL
); 
ALTER TABLE satuan ADD CONSTRAINT pk_satuan PRIMARY KEY (idsatuan);

INSERT INTO satuan (idsatuan, nama_satuan, status) VALUES
(301, 'Pcs', 1),
(302, 'Box', 1),
(303, 'Kg', 1),
(304, 'Liter', 1),
(305, 'Pack', 1);


CREATE TABLE USER (
	iduser 		INT NOT NULL,
	username 	VARCHAR(45) NOT NULL,
	password 	VARCHAR(100) NOT NULL,
	idrole 		INT NOT NULL
); 
ALTER TABLE USER ADD CONSTRAINT pk_user PRIMARY KEY (iduser); 
ALTER TABLE USER ADD CONSTRAINT fk_user FOREIGN KEY (idrole) REFERENCES ROLE (idrole);

INSERT INTO user (iduser, username, password, idrole) VALUE
(400, 'superadmin@gmail.com', 'superadmin', 100),
(401, 'adminn@gmail.com', 'adminn', 101);


CREATE TABLE margin_penjualan (
	idmargin_penjualan 		INT NOT NULL,
	created_at 					TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	presen 						DOUBLE NOT NULL, 
	status 						TINYINT NOT NULL,
	iduser 						INT NOT NULL,
	update_at 					TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
); 
ALTER TABLE margin_penjualan ADD CONSTRAINT pk_margin_penjualan PRIMARY KEY (idmargin_penjualan); 
ALTER TABLE margin_penjualan ADD CONSTRAINT fk_margin_penjualan FOREIGN KEY (iduser) REFERENCES USER (iduser);


CREATE TABLE barang (
	idbarang 			INT NOT NULL,
	jenis 				CHAR(1) NOT NULL,
	nama 					VARCHAR(45) NOT NULL,
	idsatuan 			INT NOT NULL, 
	status 				TINYINT NOT NULL,
	harga 				INT NOT NULL
); 
ALTER TABLE barang ADD CONSTRAINT pk_barang PRIMARY KEY (idbarang); 
ALTER TABLE barang ADD CONSTRAINT fk_barang FOREIGN KEY (idsatuan) REFERENCES satuan (idsatuan);

INSERT INTO barang (idbarang, jenis, nama, idsatuan, status, harga) VALUES
(2001, 'B', 'Beras Ramos Premium', 303, 1, 12000),
(2002, 'B', 'Gula Pasir Putih', 303, 1, 14500),
(2003, 'B', 'Minyak Goreng Bimoli', 304, 1, 20000),
(2004, 'B', 'Telur Ayam Ras', 303, 1, 28000),
(2010, 'B', 'Air Mineral Aqua Galon', 304, 1, 19000);


CREATE TABLE kartu_stok (
	idkartu_stok 			INT NOT NULL,
	jenis_transaksi 		CHAR(1) NOT NULL,
	masuk 					INT NOT NULL,
	keluar 					INT NOT NULL,
	stock 					INT NOT NULL,
	created_at 				TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	idtransaksi 			INT NOT NULL,
	idbarang 				INT NOT NULL
); 
ALTER TABLE kartu_stok ADD CONSTRAINT pk_kartu_stok PRIMARY KEY (idkartu_stok); 
ALTER TABLE kartu_stok ADD CONSTRAINT fk_kartu_stok FOREIGN KEY (idbarang) REFERENCES barang (idbarang);


CREATE TABLE pengadaan (
	idpengadaan 			INT NOT NULL, 
	timestamp  				TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	user_iduser 			INT NOT NULL, 
	status 					CHAR(10) NOT NULL,
	vendor_idvendor 		INT NOT NULL,
	subtotal_nilai 		INT NOT NULL,
	ppn 						INT NOT NULL,
	total_nilai 			INT NOT NULL
); 
ALTER TABLE pengadaan ADD CONSTRAINT pk_pengadaan PRIMARY KEY (idpengadaan); 
ALTER TABLE pengadaan ADD CONSTRAINT fk1_pengadaan FOREIGN KEY (user_iduser) REFERENCES USER (iduser); 
ALTER TABLE pengadaan ADD CONSTRAINT fk2_pengadaan FOREIGN KEY (vendor_idvendor) REFERENCES vendor (idvendor);


CREATE TABLE penjualan (
	idpenjualan 			INT NOT NULL,
	created_at 				TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	subtotal_nilai 		INT NOT NULL,
	ppn 						INT NOT NULL,
	total_nilai 			INT NOT NULL,
	iduser 					INT NOT NULL,
	idmargin_penjualan 	INT NOT NULL
); 
ALTER TABLE penjualan ADD CONSTRAINT pk_penjualan PRIMARY KEY (idpenjualan); 
ALTER TABLE penjualan ADD CONSTRAINT fk1_penjualan FOREIGN KEY (iduser) REFERENCES USER (iduser); 
ALTER TABLE penjualan ADD CONSTRAINT fk2_penjualan FOREIGN KEY (idmargin_penjualan) REFERENCES margin_penjualan (idmargin_penjualan);


CREATE TABLE penerimaan (
	idpenerimaan 			INT NOT NULL,
	created_at 				TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, 
	status 					CHAR(1) NOT NULL,
	idpengadaan 			INT NOT NULL,
	iduser 					INT NOT NULL
); 
ALTER TABLE penerimaan ADD CONSTRAINT pk_penerimaan PRIMARY KEY (idpenerimaan); 
ALTER TABLE penerimaan ADD CONSTRAINT fk1_penerimaan FOREIGN KEY (idpengadaan) REFERENCES pengadaan (idpengadaan); 
ALTER TABLE penerimaan ADD CONSTRAINT fk2_penerimaan FOREIGN KEY (iduser) REFERENCES USER (iduser);


CREATE TABLE retur (
	idretur 				INT NOT NULL,
	created_at 			TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	idpenerimaan 		INT NOT NULL,
	iduser 				INT NOT NULL
); 
ALTER TABLE retur ADD CONSTRAINT pk_retur PRIMARY KEY (idretur); 
ALTER TABLE retur ADD CONSTRAINT fk1_retur FOREIGN KEY (idpenerimaan) REFERENCES penerimaan (idpenerimaan); 
ALTER TABLE retur ADD CONSTRAINT fk2_retur FOREIGN KEY (iduser) REFERENCES USER (iduser);


CREATE TABLE detail_penjualan (
	iddetail_penjualan 				INT NOT NULL,
	harga_satuan 						INT NOT NULL,
	jumlah 								INT NOT NULL,
	subtotal 							INT NOT NULL,
	penjualan_idpenjualan 			INT NOT NULL,
	idbarang 							INT NOT NULL
); 
ALTER TABLE detail_penjualan ADD CONSTRAINT pk_detail_penjualan PRIMARY KEY (iddetail_penjualan);
ALTER TABLE detail_penjualan ADD CONSTRAINT fk1_detail_penjualan FOREIGN KEY (penjualan_idpenjualan) REFERENCES penjualan (idpenjualan); 
ALTER TABLE detail_penjualan ADD CONSTRAINT fk2_detail_penjualan FOREIGN KEY (idbarang) REFERENCES barang (idbarang);


CREATE TABLE detail_pengadaan (
	iddetail_pengadaan 				INT NOT NULL,
	harga_satuan 						INT NOT NULL,
	jumlah 								INT NOT NULL,
	sub_total 							INT NOT NULL,
	idbarang 							INT NOT NULL,
	idpengadaan 						INT NOT NULL
); 
ALTER TABLE detail_pengadaan ADD CONSTRAINT pk_detail_pengadaan PRIMARY KEY (iddetail_pengadaan); 
ALTER TABLE detail_pengadaan ADD CONSTRAINT fk1_detail_pengadaan FOREIGN KEY (idbarang) REFERENCES barang (idbarang); 
ALTER TABLE detail_pengadaan ADD CONSTRAINT fk2_detail_pengadaan FOREIGN KEY (idpengadaan) REFERENCES pengadaan (idpengadaan);


CREATE TABLE detail_penerimaan (
	iddetail_penerimaan 				INT NOT NULL,
	idpenerimaan 						INT NOT NULL,
	barang_idbarang 					INT NOT NULL,
	jumlah_terima 						INT NOT NULL,
	harga_satuan_terima 				INT NOT NULL,
	sub_total_terima 					INT NOT NULL
); 
ALTER TABLE detail_penerimaan ADD CONSTRAINT pk_detail_penerimaan PRIMARY KEY (iddetail_penerimaan); 
ALTER TABLE detail_penerimaan ADD CONSTRAINT fk1_detail_penerimaan FOREIGN KEY (idpenerimaan) REFERENCES penerimaan (idpenerimaan); 
ALTER TABLE detail_penerimaan ADD CONSTRAINT fk2_detail_penerimaan FOREIGN KEY (barang_idbarang) REFERENCES barang (idbarang);


CREATE TABLE detail_retur (
	iddetail_retur 				INT NOT NULL,
	jumlah 							INT NOT NULL,
	alasan 							VARCHAR(200) NOT NULL,
	idretur 							INT NOT NULL,
	iddetail_penerimaan 			INT NOT NULL
); 
ALTER TABLE detail_retur ADD CONSTRAINT pk_detail_retur PRIMARY KEY (iddetail_retur); 
ALTER TABLE detail_retur ADD CONSTRAINT fk1_detail_retur FOREIGN KEY (idretur) REFERENCES retur (idretur); 
ALTER TABLE detail_retur ADD CONSTRAINT fk2_detail_retur FOREIGN KEY (iddetail_penerimaan) REFERENCES detail_penerimaan (iddetail_penerimaan);


-- AUTO INCREMENT REVISI
ALTER TABLE user DROP FOREIGN KEY fk_user;
ALTER TABLE role MODIFY idrole INT AUTO_INCREMENT;
ALTER TABLE user ADD CONSTRAINT fk_user FOREIGN KEY (idrole) REFERENCES role (idrole);

ALTER TABLE pengadaan DROP FOREIGN KEY fk2_pengadaan;
ALTER TABLE vendor MODIFY idvendor INT AUTO_INCREMENT;
ALTER TABLE pengadaan ADD CONSTRAINT fk2_pengadaan FOREIGN KEY (vendor_idvendor) REFERENCES vendor (idvendor);

ALTER TABLE barang DROP FOREIGN KEY fk_barang;
ALTER TABLE satuan MODIFY idsatuan INT NOT NULL AUTO_INCREMENT;
ALTER TABLE barang ADD CONSTRAINT fk_barang FOREIGN KEY (idsatuan) REFERENCES satuan (idsatuan);

ALTER TABLE pengadaan DROP FOREIGN KEY fk1_pengadaan;
ALTER TABLE margin_penjualan DROP FOREIGN KEY fk_margin_penjualan;
ALTER TABLE penjualan DROP FOREIGN KEY fk1_penjualan;
ALTER TABLE penerimaan DROP FOREIGN KEY fk2_penerimaan;
ALTER TABLE retur DROP FOREIGN KEY fk2_retur;
ALTER TABLE user MODIFY iduser INT NOT NULL AUTO_INCREMENT;
ALTER TABLE pengadaan ADD CONSTRAINT fk1_pengadaan FOREIGN KEY (user_iduser) REFERENCES user(iduser);
ALTER TABLE margin_penjualan ADD CONSTRAINT fk_margin_penjualan FOREIGN KEY (iduser) REFERENCES user(iduser);
ALTER TABLE penjualan ADD CONSTRAINT fk1_penjualan FOREIGN KEY (iduser) REFERENCES user(iduser);
ALTER TABLE penerimaan ADD CONSTRAINT fk2_penerimaan FOREIGN KEY (iduser) REFERENCES user(iduser);
ALTER TABLE retur ADD CONSTRAINT fk2_retur FOREIGN KEY (iduser) REFERENCES user(iduser);

ALTER TABLE kartu_stok DROP FOREIGN KEY fk_kartu_stok;
ALTER TABLE detail_penjualan DROP FOREIGN KEY fk2_detail_penjualan;
ALTER TABLE detail_pengadaan DROP FOREIGN KEY fk1_detail_pengadaan;
ALTER TABLE detail_penerimaan DROP FOREIGN KEY fk2_detail_penerimaan;
ALTER TABLE barang MODIFY idbarang INT NOT NULL AUTO_INCREMENT;
ALTER TABLE kartu_stok ADD CONSTRAINT fk_kartu_stok FOREIGN KEY (idbarang) REFERENCES barang (idbarang);
ALTER TABLE detail_penjualan ADD CONSTRAINT fk2_detail_penjualan FOREIGN KEY (idbarang) REFERENCES barang (idbarang);
ALTER TABLE detail_pengadaan ADD CONSTRAINT fk1_detail_pengadaan FOREIGN KEY (idbarang) REFERENCES barang (idbarang);
ALTER TABLE detail_penerimaan ADD CONSTRAINT fk2_detail_penerimaan FOREIGN KEY (barang_idbarang) REFERENCES barang (idbarang);

ALTER TABLE penjualan DROP FOREIGN KEY fk2_penjualan;
ALTER TABLE margin_penjualan MODIFY idmargin_penjualan INT AUTO_INCREMENT;
ALTER TABLE penjualan ADD CONSTRAINT fk2_penjualan FOREIGN KEY (idmargin_penjualan) REFERENCES margin_penjualan (idmargin_penjualan);

ALTER TABLE penerimaan DROP FOREIGN KEY fk1_penerimaan;
ALTER TABLE detail_pengadaan DROP FOREIGN KEY fk2_detail_pengadaan;
ALTER TABLE pengadaan MODIFY idpengadaan INT AUTO_INCREMENT;
ALTER TABLE penerimaan ADD CONSTRAINT fk1_penerimaan FOREIGN KEY (idpengadaan) REFERENCES pengadaan (idpengadaan); 
ALTER TABLE detail_pengadaan ADD CONSTRAINT fk2_detail_pengadaan FOREIGN KEY (idpengadaan) REFERENCES pengadaan (idpengadaan);

ALTER TABLE retur DROP FOREIGN KEY fk1_retur;
ALTER TABLE detail_penerimaan DROP FOREIGN KEY fk1_detail_penerimaan;
ALTER TABLE penerimaan MODIFY idpenerimaan INT AUTO_INCREMENT;
ALTER TABLE retur ADD CONSTRAINT fk1_retur FOREIGN KEY (idpenerimaan) REFERENCES penerimaan (idpenerimaan); 
ALTER TABLE detail_penerimaan ADD CONSTRAINT fk1_detail_penerimaan FOREIGN KEY (idpenerimaan) REFERENCES penerimaan (idpenerimaan); 

ALTER TABLE detail_penjualan DROP FOREIGN KEY fk1_detail_penjualan;
ALTER TABLE penjualan MODIFY idpenjualan INT AUTO_INCREMENT;
ALTER TABLE detail_penjualan ADD CONSTRAINT fk1_detail_penjualan FOREIGN KEY (penjualan_idpenjualan) REFERENCES penjualan (idpenjualan); 

ALTER TABLE detail_retur DROP FOREIGN KEY fk1_detail_retur;
ALTER TABLE retur MODIFY idretur INT AUTO_INCREMENT;
ALTER TABLE detail_retur ADD CONSTRAINT fk1_detail_retur FOREIGN KEY (idretur) REFERENCES retur (idretur); 

ALTER TABLE kartu_stok MODIFY idkartu_stok INT AUTO_INCREMENT;

ALTER TABLE detail_pengadaan MODIFY iddetail_pengadaan INT AUTO_INCREMENT;

ALTER TABLE detail_retur DROP FOREIGN KEY fk2_detail_retur;
ALTER TABLE detail_penerimaan MODIFY iddetail_penerimaan INT AUTO_INCREMENT;
ALTER TABLE detail_retur ADD CONSTRAINT fk2_detail_retur FOREIGN KEY (iddetail_penerimaan) REFERENCES detail_penerimaan (iddetail_penerimaan);

ALTER TABLE detail_penjualan MODIFY iddetail_penjualan INT AUTO_INCREMENT;

ALTER TABLE detail_retur MODIFY iddetail_retur INT AUTO_INCREMENT;


-- view viewwwww --
DROP VIEW IF EXISTS view_margin_nonaktif;
DROP VIEW IF EXISTS view_barang_nonaktif;
DROP VIEW IF EXISTS view_satuan_nonaktif;
DROP VIEW IF EXISTS view_vendor_nonaktif;
DROP VIEW IF EXISTS view_detail_penerimaan;
DROP VIEW IF EXISTS view_detail_penjualan;
DROP VIEW IF EXISTS view_stok_barang;
DROP VIEW IF EXISTS view_satuan_admin;
DROP VIEW IF EXISTS view_vendor_admin;
DROP VIEW IF EXISTS view_barang_admin;
DROP VIEW IF EXISTS view_user_admin;
DROP VIEW IF EXISTS view_barang_superadmin;
DROP VIEW IF EXISTS view_satuan_superadmin;
DROP VIEW IF EXISTS view_vendor_superadmin;
DROP VIEW IF EXISTS view_user_superadmin;
DROP VIEW IF EXISTS view_margin_penjualan;
DROP VIEW IF EXISTS view_penjualan_superadmin;
DROP VIEW IF EXISTS view_penerimaan_superadmin;
DROP VIEW IF EXISTS view_pengadaan_superadmin;


CREATE VIEW view_pengadaan_superadmin AS
SELECT  p.idpengadaan, p.timestamp, v.nama_vendor, u.username AS dibuat_oleh, p.subtotal_nilai, p.ppn, p.total_nilai, p.status
FROM pengadaan p
JOIN vendor v ON p.vendor_idvendor = v.idvendor
JOIN user u ON p.user_iduser = u.iduser;

CREATE VIEW view_penerimaan_superadmin AS
SELECT pr.idpenerimaan, pr.created_at, p.idpengadaan, v.nama_vendor, u.username AS diterima_oleh, pr.status
FROM penerimaan pr
JOIN pengadaan p ON pr.idpengadaan = p.idpengadaan
JOIN vendor v ON p.vendor_idvendor = v.idvendor
JOIN user u ON pr.iduser = u.iduser;

CREATE VIEW view_penjualan_superadmin AS
SELECT pj.idpenjualan, pj.created_at, u.username AS dibuat_oleh, m.presen AS margin, pj.subtotal_nilai, pj.ppn, pj.total_nilai
FROM penjualan pj
JOIN user u ON pj.iduser = u.iduser
JOIN margin_penjualan m ON pj.idmargin_penjualan = m.idmargin_penjualan;

CREATE VIEW view_margin_penjualan AS
SELECT m.idmargin_penjualan, m.presen,
    CASE 
        WHEN m.status = 1 THEN 'Aktif'
        WHEN m.status = 0 THEN 'Tidak Aktif'
        ELSE 'Tidak Diketahui'
    END AS status,
    m.status as status_code, u.username
FROM margin_penjualan m
JOIN user u ON m.iduser = u.iduser;

CREATE VIEW view_user_superadmin AS
SELECT u.iduser, u.username, r.nama_role
FROM user u
JOIN role r ON u.idrole = r.idrole;

CREATE VIEW view_vendor_superadmin AS
SELECT idvendor, nama_vendor, badan_hukum, status AS status_code,
    CASE 
        WHEN status = '1' THEN 'Aktif'
        WHEN status = '0' THEN 'Tidak Aktif'
        ELSE 'Tidak Diketahui'
    END AS status
FROM vendor;

CREATE VIEW view_satuan_superadmin AS
SELECT idsatuan, nama_satuan, status AS status_code, 
    CASE 
        WHEN status = '1' THEN 'Aktif'
        WHEN status = '0' THEN 'Tidak Aktif'
        ELSE 'Tidak Diketahui'
    END AS status
FROM satuan;

CREATE VIEW view_barang_superadmin AS 
SELECT b.idbarang, b.jenis, b.nama, s.nama_satuan, b.idsatuan, b.status AS status_code, 
    CASE 
        WHEN b.status = '1' THEN 'Aktif'
        WHEN b.status = '0' THEN 'Tidak Aktif'
        ELSE 'Tidak Diketahui'
    END AS status,
	b.harga
FROM barang b
JOIN satuan s ON b.idsatuan = s.idsatuan;

CREATE VIEW view_user_admin AS
SELECT u.iduser, u.username, r.nama_role
FROM user u
JOIN role r ON u.idrole = r.idrole;

CREATE VIEW view_barang_admin AS 
SELECT b.idbarang, b.jenis, b.nama, s.nama_satuan, b.idsatuan, b.harga
FROM barang b
JOIN satuan s ON b.idsatuan = s.idsatuan
WHERE b.status = 1;

CREATE VIEW view_vendor_admin AS
SELECT idvendor, nama_vendor
FROM vendor
WHERE status = 1;

CREATE VIEW view_satuan_admin AS
SELECT idsatuan, nama_satuan
FROM satuan
WHERE status = 1;

CREATE VIEW view_stok_barang AS
SELECT b.idbarang, b.nama, COALESCE(SUM(k.masuk - k.keluar), 0) AS stok_akhir
FROM barang b
LEFT JOIN kartu_stok k ON b.idbarang = k.idbarang
GROUP BY b.idbarang, b.nama;

CREATE VIEW view_detail_penjualan AS
SELECT dp.iddetail_penjualan, p.idpenjualan, b.nama AS nama_barang, dp.jumlah, dp.harga_satuan, dp.subtotal
FROM detail_penjualan dp
JOIN penjualan p ON dp.penjualan_idpenjualan = p.idpenjualan
JOIN barang b ON dp.idbarang = b.idbarang;

CREATE VIEW view_detail_penerimaan AS
SELECT dp.iddetail_penerimaan, p.idpenerimaan, b.nama AS nama_barang, dp.jumlah_terima, dp.harga_satuan_terima, dp.sub_total_terima
FROM detail_penerimaan dp
JOIN penerimaan p ON dp.idpenerimaan = p.idpenerimaan
JOIN barang b ON dp.barang_idbarang = b.idbarang;

CREATE VIEW view_vendor_nonaktif AS
SELECT idvendor, nama_vendor, badan_hukum
FROM vendor
WHERE status = 0;

CREATE VIEW view_satuan_nonaktif AS
SELECT idsatuan, nama_satuan
FROM satuan
WHERE status = 0;

CREATE VIEW view_barang_nonaktif AS 
SELECT b.idbarang, b.jenis, b.nama, s.nama_satuan, b.idsatuan, b.harga
FROM barang b
JOIN satuan s ON b.idsatuan = s.idsatuan
WHERE b.status = 0;

CREATE VIEW view_margin_nonaktif AS
SELECT m.idmargin_penjualan, m.presen, u.username
FROM margin_penjualan m
JOIN user u ON m.iduser = u.iduser
WHERE m.status = 0;


DELIMITER $$

-- STORED PROCEDUREEEE -- 
DROP PROCEDURE IF EXISTS proc_tambah_margin_penjualan$$

CREATE PROCEDURE proc_tambah_margin_penjualan(
    IN p_persen DOUBLE,
    IN p_iduser INT
)
BEGIN
    UPDATE margin_penjualan SET status = 0 WHERE status = 1;
    INSERT INTO margin_penjualan (presen, status, iduser)
    VALUES (p_persen, 1, p_iduser);
END $$


-- FUNCTIONNN 
DROP FUNCTION IF EXISTS hitung_margin_aktif$$

CREATE FUNCTION hitung_margin_aktif()
RETURNS DOUBLE
DETERMINISTIC
BEGIN
    DECLARE v_margin DOUBLE DEFAULT 0;
    SELECT presen INTO v_margin
    FROM margin_penjualan
    WHERE status = 1
    ORDER BY idmargin_penjualan DESC
    LIMIT 1;
    RETURN IFNULL(v_margin, 0);
END $$ 


-- TRIGGERRRR 
DROP TRIGGER IF EXISTS trg_penjualan_stok_keluar$$
DROP TRIGGER IF EXISTS trg_penerimaan_stok_masuk$$
DROP TRIGGER IF EXISTS trg_retur_stok_keluar$$


CREATE TRIGGER trg_penjualan_stok_keluar
AFTER INSERT ON detail_penjualan 
FOR EACH ROW
BEGIN
    DECLARE v_stok_sebelumnya INT;
    SET v_stok_sebelumnya = IFNULL(
        (SELECT stock 
         FROM kartu_stok 
         WHERE idbarang = NEW.idbarang 
         ORDER BY idkartu_stok DESC 
         LIMIT 1), 
    0);
    
    INSERT INTO kartu_stok (jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang)
    VALUES ('J', 0, NEW.jumlah, v_stok_sebelumnya - NEW.jumlah, NEW.penjualan_idpenjualan, NEW.idbarang 
    );
END $$


CREATE TRIGGER trg_penerimaan_stok_masuk
AFTER INSERT ON detail_penerimaan 
FOR EACH ROW
BEGIN
    DECLARE v_stok_sebelumnya INT;
    SET v_stok_sebelumnya = IFNULL(
        (SELECT stock 
         FROM kartu_stok 
         WHERE idbarang = NEW.barang_idbarang 
         ORDER BY idkartu_stok DESC 
         LIMIT 1), 
    0);

    INSERT INTO kartu_stok (jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang)
    VALUES ('B', NEW.jumlah_terima, 0, v_stok_sebelumnya + NEW.jumlah_terima, NEW.idpenerimaan, NEW.barang_idbarang 
    );
END $$


CREATE TRIGGER trg_retur_stok_keluar
AFTER INSERT ON detail_retur 
FOR EACH ROW
BEGIN
    DECLARE v_stok_sebelumnya INT;
    DECLARE v_idbarang INT;

    SELECT barang_idbarang 
    INTO v_idbarang 
    FROM detail_penerimaan 
    WHERE iddetail_penerimaan = NEW.iddetail_penerimaan;

    SET v_stok_sebelumnya = IFNULL(
        (SELECT stock 
         FROM kartu_stok 
         WHERE idbarang = v_idbarang 
         ORDER BY idkartu_stok DESC 
         LIMIT 1), 
    0);

    INSERT INTO kartu_stok (jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang)
    VALUES ('R', 0, NEW.jumlah, v_stok_sebelumnya - NEW.jumlah, NEW.idretur, v_idbarang 
    );
END $$


-- (TRIGGER TOTAL PENGADAAN)
DROP TRIGGER IF EXISTS trg_after_detail_pengadaan_insert$$
DROP TRIGGER IF EXISTS trg_after_detail_pengadaan_update$$
DROP TRIGGER IF EXISTS trg_after_detail_pengadaan_delete$$
DROP PROCEDURE IF EXISTS sp_update_pengadaan_totals$$


CREATE PROCEDURE sp_update_pengadaan_totals(IN p_idpengadaan INT)
BEGIN
    DECLARE v_subtotal INT;
    DECLARE v_ppn INT;
    DECLARE v_total INT;

    SELECT IFNULL(SUM(sub_total), 0)
    INTO v_subtotal
    FROM detail_pengadaan
    WHERE idpengadaan = p_idpengadaan;

    SET v_ppn = FLOOR(v_subtotal * 0.10); 
    SET v_total = v_subtotal + v_ppn;

    UPDATE pengadaan
    SET 
        subtotal_nilai = v_subtotal,
        ppn = v_ppn,
        total_nilai = v_total
    WHERE idpengadaan = p_idpengadaan;
END $$


CREATE TRIGGER trg_after_detail_pengadaan_insert
AFTER INSERT ON detail_pengadaan
FOR EACH ROW
BEGIN
    CALL sp_update_pengadaan_totals(NEW.idpengadaan);
END $$


CREATE TRIGGER trg_after_detail_pengadaan_update
AFTER UPDATE ON detail_pengadaan
FOR EACH ROW
BEGIN
    CALL sp_update_pengadaan_totals(NEW.idpengadaan);
    IF OLD.idpengadaan != NEW.idpengadaan THEN
        CALL sp_update_pengadaan_totals(OLD.idpengadaan);
    END IF;
END $$


CREATE TRIGGER trg_after_detail_pengadaan_delete
AFTER DELETE ON detail_pengadaan
FOR EACH ROW
BEGIN
    CALL sp_update_pengadaan_totals(OLD.idpengadaan);
END $$


-- (TRIGGER TOTAL PENJUALAN)
DROP TRIGGER IF EXISTS trg_after_detail_penjualan_insert$$
DROP TRIGGER IF EXISTS trg_after_detail_penjualan_update$$
DROP TRIGGER IF EXISTS trg_after_detail_penjualan_delete$$
DROP PROCEDURE IF EXISTS sp_update_penjualan_totals$$


CREATE PROCEDURE sp_update_penjualan_totals(IN p_idpenjualan INT)
BEGIN
    DECLARE v_subtotal INT;
    DECLARE v_ppn INT;
    DECLARE v_total INT;

    SELECT IFNULL(SUM(subtotal), 0)
    INTO v_subtotal
    FROM detail_penjualan
    WHERE penjualan_idpenjualan = p_idpenjualan;

    SET v_ppn = FLOOR(v_subtotal * 0.10); 
    SET v_total = v_subtotal + v_ppn;

    UPDATE penjualan
    SET 
        subtotal_nilai = v_subtotal,
        ppn = v_ppn,
        total_nilai = v_total
    WHERE idpenjualan = p_idpenjualan;
END $$


CREATE TRIGGER trg_after_detail_penjualan_insert
AFTER INSERT ON detail_penjualan
FOR EACH ROW
BEGIN
    CALL sp_update_penjualan_totals(NEW.penjualan_idpenjualan);
END $$


CREATE TRIGGER trg_after_detail_penjualan_update
AFTER UPDATE ON detail_penjualan
FOR EACH ROW
BEGIN
    CALL sp_update_penjualan_totals(NEW.penjualan_idpenjualan);
    IF OLD.penjualan_idpenjualan != NEW.penjualan_idpenjualan THEN
        CALL sp_update_penjualan_totals(OLD.penjualan_idpenjualan);
    END IF;
END $$


CREATE TRIGGER trg_after_detail_penjualan_delete
AFTER DELETE ON detail_penjualan
FOR EACH ROW
BEGIN
    CALL sp_update_penjualan_totals(OLD.penjualan_idpenjualan);
END $$

DELIMITER ;