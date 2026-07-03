-- ═══════════════════════════════════════════════════════
--  Laufey — Seed Admin User
--  Username: admin  |  Password: admin123
--  Import ke database: laufey_db
-- ═══════════════════════════════════════════════════════

INSERT IGNORE INTO `users` (`username`, `email`, `password_hash`, `display_name`, `role`, `is_active`)
VALUES ('admin', 'admin@laufey.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin', 1);
