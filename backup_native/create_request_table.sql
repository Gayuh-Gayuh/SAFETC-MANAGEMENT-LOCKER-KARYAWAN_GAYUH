-- Buat tabel request_locker untuk menyimpan permintaan locker
CREATE TABLE IF NOT EXISTS request_locker (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employees_id INT NOT NULL,
    locker_id INT NULL,
    seksi VARCHAR(100) NOT NULL,
    gender ENUM('Laki-laki', 'Perempuan') NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'completed') DEFAULT 'pending',
    tanggal_request DATETIME NOT NULL,
    tanggal_approve DATETIME NULL,
    catatan TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employees_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (locker_id) REFERENCES locker(id) ON DELETE SET NULL
);
