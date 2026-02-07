CREATE TABLE IF NOT EXISTS chat_ai_status (
    user_id VARCHAR(255) PRIMARY KEY,
    is_ai_active TINYINT(1) NOT NULL DEFAULT 1
);