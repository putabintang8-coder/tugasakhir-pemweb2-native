CREATE TABLE IF NOT EXISTS loans (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    archive_id BIGINT NOT NULL,
    borrower_id BIGINT NOT NULL,
    approved_by BIGINT NULL,
    purpose TEXT NOT NULL,
    requested_at TIMESTAMP NOT NULL,
    due_date DATE NOT NULL,
    returned_at TIMESTAMP NULL,
    status VARCHAR(15) NOT NULL CHECK (status IN ('diajukan','disetujui','ditolak','dipinjam','dikembalikan','terlambat')),
    FOREIGN KEY (archive_id) REFERENCES archives(id),
    FOREIGN KEY (borrower_id) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
