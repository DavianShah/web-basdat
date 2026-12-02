ALTER TABLE app_user DROP CONSTRAINT app_user_role_check;
ALTER TABLE app_user ADD CONSTRAINT app_user_role_check CHECK (role IN ('ADMIN', 'PEMIMPIN'));
ALTER TABLE app_user ADD COLUMN proyek_id CHAR(3) REFERENCES proyek(proyek_id) ON DELETE SET NULL ON UPDATE CASCADE;
CREATE INDEX idx_app_user_proyek ON app_user(proyek_id);
