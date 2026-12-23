-- Run once against an existing database to enable portal-only announcements
-- and make the announcements page visible to every signed-in portal user.
ALTER TABLE announcements
  ADD COLUMN is_public TINYINT(1) NOT NULL DEFAULT 1 AFTER is_active;

UPDATE menu_items
SET permission_required = NULL
WHERE module = 'announcements'
  AND url = 'views/announcements';
