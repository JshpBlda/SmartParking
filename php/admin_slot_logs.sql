CREATE TABLE IF NOT EXISTS admin_slot_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin VARCHAR(100) NOT NULL,
    action VARCHAR(20) NOT NULL, -- add, remove, edit
    details VARCHAR(255) NOT NULL,
    log_time DATETIME NOT NULL
);
