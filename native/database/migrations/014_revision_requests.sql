CREATE TABLE IF NOT EXISTS revision_requests (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    archive_id BIGINT NOT NULL,
    requested_by BIGINT NOT NULL,
    assigned_to BIGINT NOT NULL,
    note TEXT NOT NULL,
    status VARCHAR(15) NOT NULL CHECK (status IN ('terbuka','diperbaiki','selesai')),
    staff_response TEXT NULL,
    resolved_at TIMESTAMP NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (archive_id) REFERENCES archives(id),
    FOREIGN KEY (requested_by) REFERENCES users(id),
    FOREIGN KEY (assigned_to) REFERENCES users(id),
    INDEX archive_revision_status (archive_id,status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
