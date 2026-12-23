-- Run once against an existing database to enable announcement image uploads.
ALTER TABLE announcements
  ADD COLUMN image VARCHAR(255) DEFAULT NULL AFTER department_name;
