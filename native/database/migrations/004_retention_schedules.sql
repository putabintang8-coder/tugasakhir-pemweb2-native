CREATE TABLE IF NOT EXISTS retention_schedules (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    active_years INT UNSIGNED NOT NULL,
    inactive_years INT UNSIGNED NOT NULL,
    final_disposition VARCHAR(20) NOT NULL CHECK (final_disposition IN ('musnah','permanen','dinilai_kembali')),
    notes TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
