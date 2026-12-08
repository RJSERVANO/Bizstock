CREATE TABLE web_sessions (
 session_key CHAR(64) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
 payload MEDIUMBLOB NOT NULL,
 expires_at BIGINT UNSIGNED NOT NULL,
 INDEX idx_web_sessions_expiry (expires_at)
) ENGINE=InnoDB;

CREATE TABLE private_image_objects (
 object_key VARCHAR(37) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
 content MEDIUMBLOB NOT NULL,
 created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB;
