CREATE TABLE IF NOT EXISTS archive_access (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    archive_id BIGINT NOT NULL,
    user_id BIGINT NULL,
    unit_id BIGINT NULL,
    permission VARCHAR(10) NOT NULL CHECK (permission IN ('view','download','edit')),
    CHECK ((user_id IS NULL) <> (unit_id IS NULL)),
    FOREIGN KEY (archive_id) REFERENCES archives(id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (unit_id) REFERENCES units(id),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
