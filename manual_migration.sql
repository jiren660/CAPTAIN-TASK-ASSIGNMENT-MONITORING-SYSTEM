-- Run this SQL manually against your MySQL 'captain' database
-- if artisan migrate fails because MySQL is not running.
-- After starting XAMPP/MySQL, you can also just run: php artisan migrate

ALTER TABLE `projects`
    ADD COLUMN `approval_status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'approved' AFTER `status`,
    ADD COLUMN `due_date` DATETIME NULL AFTER `approval_status`;

-- Mark the migration as done so Laravel doesn't try to run it again
INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_06_25_043243_add_pending_approval_to_projects_table', MAX(batch) + 1
FROM `migrations`;
