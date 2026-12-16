-- ============================================================================
-- Government PG College, Pratapgarh - CRM Database Changes
-- Includes:
--   1. Add `candidate_name` column to `student_application`
--   2. Create `settings` table for dynamic admission fee & insert default row
-- ============================================================================

-- 1. Add candidate_name column to student_application
ALTER TABLE `student_application`
ADD COLUMN `candidate_name` VARCHAR(255) NULL AFTER `application_no`;

-- 2. Create settings table for dynamic Admission Fee
CREATE TABLE IF NOT EXISTS `settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `admission_fee` DECIMAL(10,2) NOT NULL DEFAULT 1.00,
  `processing_charge` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Insert default fee row only if settings table is empty
INSERT INTO `settings` (`admission_fee`, `processing_charge`, `created_at`, `updated_at`)
SELECT 1.00, 0.00, NOW(), NOW()
WHERE NOT EXISTS (SELECT 1 FROM `settings`);
