CREATE TABLE IF NOT EXISTS chat_ai_status (
    user_id VARCHAR(32) PRIMARY KEY,
    is_ai_active TINYINT(1) DEFAULT 1
);