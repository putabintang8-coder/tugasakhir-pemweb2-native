CREATE TABLE IF NOT EXISTS notifications (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    sender_id BIGINT NULL,
    archive_id BIGINT NULL,
    revision_request_id BIGINT NULL,
    type VARCHAR(30) NOT NULL CHECK (type IN ('revisi_diminta','revisi_diperbaiki','revisi_selesai')),
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN NOT NULL DEFAULT FALSE,
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (sender_id) REFERENCES users(id),
    FOREIGN KEY (archive_id) REFERENCES archives(id),
    FOREIGN KEY (revision_request_id) REFERENCES revision_requests(id),
    INDEX user_notifications (user_id,is_read,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
