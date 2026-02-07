-- Migration: Add per-date operating hours
ALTER TABLE system_settings 
ADD COLUMN operating_date DATE DEFAULT NULL;

-- For existing data, set operating_date to today for the current row
UPDATE system_settings SET operating_date = CURDATE() WHERE id = 1;

-- Remove unique id constraint, use (operating_date) as unique
ALTER TABLE system_settings DROP PRIMARY KEY, ADD PRIMARY KEY (operating_date);

-- Remove id column if not needed
ALTER TABLE system_settings DROP COLUMN id;