-- Migration: personas from user_id (1:1) to created_by + user_personas junction (M:N)
-- Run this against your existing database

ALTER TABLE personas DROP FOREIGN KEY personas_ibfk_1;
ALTER TABLE personas CHANGE COLUMN user_id created_by INT NULL;
ALTER TABLE personas ADD FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL;

CREATE TABLE IF NOT EXISTS user_personas (
    user_id INT NOT NULL,
    persona_id INT NOT NULL,
    PRIMARY KEY (user_id, persona_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (persona_id) REFERENCES personas(id) ON DELETE CASCADE
);

-- If old personas had user_id, migrate them as assignments
INSERT IGNORE INTO user_personas (user_id, persona_id)
SELECT created_by, id FROM personas WHERE created_by IS NOT NULL;