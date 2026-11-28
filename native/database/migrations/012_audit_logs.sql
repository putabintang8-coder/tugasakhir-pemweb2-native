CREATE TABLE IF NOT EXISTS audit_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NULL,
    archive_id BIGINT NULL,
    action VARCHAR(50) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    metadata JSON NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (archive_id) REFERENCES archives(id),
    INDEX archive_activity (archive_id,created_at),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
