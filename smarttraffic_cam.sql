CREATE DATABASE smarttraffic_cam;

USE smarttraffic_cam;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255)
);

CREATE TABLE monitoring (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    lokasi_cctv VARCHAR(255),
    waktu_monitoring DATETIME,
    jumlah_kendaraan INT,
    status_kemacetan VARCHAR(50),
    deskripsi TEXT,
    foto_bukti VARCHAR(255)
);
