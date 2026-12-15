-- ============================================================================
-- KhareedBecho schema fix migration -- 2026-12-15
-- Target: MariaDB on InfinityFree (phpMyAdmin). Run AFTER importing
-- database/buynsell.zip -> buynsell.sql (see database/schema_fix_notes.md).
--
-- Take a backup/export first. This file is as idempotent as MariaDB allows:
--   * ADD COLUMN IF NOT EXISTS / CREATE TABLE IF NOT EXISTS  -> safe to re-run
--   * MODIFY (widening only) and the seed UPDATEs            -> safe to re-run
--   * ADD PRIMARY KEY (section 1) is a PLAIN statement: if the PK already
--     exists it errors ("Multiple primary key defined") and phpMyAdmin may
--     stop there. That error is expected/harmless on an already-fixed DB --
--     skip that one statement and run the rest of the file.
--
-- LIVE DB NOTE: parts of section 1 were already applied by hand on
-- 2026-12-15 (users.password widened, users.id PK + AUTO_INCREMENT added,
-- profile_picture / is_verified / verification_token added). Re-running this
-- file on that DB should only trip the ADD PRIMARY KEY statement above.
--
-- Base schema reality (from buynsell.sql in buynsell.zip):
--   users(id, name, username, email, password VARCHAR(40), phone, usertype,
--         registrationdate, lastlogindate, blocked)  -- PK/AUTO_INCREMENT are
--         added at the end of the dump, but the live DB had drifted and was
--         missing them, hence section 1 re-asserts them.
--   admin(id, firstname, lastname, username, email, password VARCHAR(40),
--         `group`)
--   product(id, user_id, title VARCHAR(40), description VARCHAR(200), price,
--           image, areaid, subareaid, categoryid, subcategoryid, adtype,
--           `condition`, approve, hotitem, adddate, expiredate)
--   category(id, categoryname, categorydescription, createdate)
--   subcategory / area / subarea: no changes needed.
-- ============================================================================


-- ----------------------------------------------------------------------------
-- 1. users: columns the current code writes/reads but the dump lacks
--    (usersingup.php, profile.php, function/email_verification.php), a
--    password column wide enough for password_hash() bcrypt output (60 chars;
--    VARCHAR(40) silently truncated it), and id as PK + AUTO_INCREMENT.
-- ----------------------------------------------------------------------------

ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `profile_picture` VARCHAR(255) NULL;
-- NOTE: code currently writes/checks is_verified as 'N'/'Y'
-- (config/signup_config.php, function/email_verification.php,
-- verification_notice.php, function/connection.php). This migration creates
-- it as TINYINT(1) 0/1 as applied on the live DB on 2026-12-15; the PHP must
-- be aligned to 0/1 (or this column changed back to VARCHAR(1) DEFAULT 'N')
-- or verification state will not stick. See schema_fix_notes.md.
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `is_verified` TINYINT(1) NOT NULL DEFAULT 0;
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `verification_token` VARCHAR(255) NULL;
-- token_expires is required by function/email_verification.php (it also
-- self-adds verification_token/token_expires at runtime if missing).
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `token_expires` DATETIME NULL;

-- Widen only: VARCHAR(40) -> VARCHAR(255). Safe to re-run.
ALTER TABLE `users` MODIFY `password` VARCHAR(255) NOT NULL;

-- Before adding the PK, check for duplicate / NULL ids (run manually first;
-- must return zero rows, otherwise fix the duplicates before continuing):
--   SELECT `id`, COUNT(*) AS c FROM `users` GROUP BY `id` HAVING c > 1;
--   SELECT COUNT(*) FROM `users` WHERE `id` IS NULL;
-- Plain statement (MariaDB has no ADD PRIMARY KEY IF NOT EXISTS): errors
-- harmlessly if the PK already exists -- skip it and continue with the rest.
ALTER TABLE `users` ADD PRIMARY KEY (`id`);
-- Safe to re-run once id is the PK.
ALTER TABLE `users` MODIFY `id` INT NOT NULL AUTO_INCREMENT;

-- Widen identity columns (dump had name/username/email VARCHAR(40),
-- phone VARCHAR(15): long emails were truncated) and give the datetime
-- columns defaults so strict-mode INSERTs that omit lastlogindate work.
ALTER TABLE `users` MODIFY `name` VARCHAR(100) NOT NULL;
ALTER TABLE `users` MODIFY `username` VARCHAR(100) NOT NULL;
ALTER TABLE `users` MODIFY `email` VARCHAR(255) NOT NULL;
ALTER TABLE `users` MODIFY `phone` VARCHAR(20) NOT NULL;
ALTER TABLE `users` MODIFY `registrationdate` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;
ALTER TABLE `users` MODIFY `lastlogindate` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;


-- ----------------------------------------------------------------------------
-- 2. admin: same bcrypt widening (dump has VARCHAR(40)).
-- ----------------------------------------------------------------------------

ALTER TABLE `admin` MODIFY `password` VARCHAR(255) NOT NULL;


-- ----------------------------------------------------------------------------
-- 3. product: columns adspost.php INSERTs (additional_images, phone, email),
--    mark-as-sold.php UPDATEs (status, sold_date) and profile.php reads
--    (status), plus widening title VARCHAR(40)->100 and
--    description VARCHAR(200)->TEXT. Widening only; safe to re-run.
--    (The FULLTEXT index on description in the dump is valid on TEXT too.)
-- ----------------------------------------------------------------------------

ALTER TABLE `product` ADD COLUMN IF NOT EXISTS `additional_images` TEXT NULL;
ALTER TABLE `product` ADD COLUMN IF NOT EXISTS `phone` VARCHAR(20) NULL;
ALTER TABLE `product` ADD COLUMN IF NOT EXISTS `email` VARCHAR(255) NULL;
ALTER TABLE `product` ADD COLUMN IF NOT EXISTS `status` VARCHAR(20) NOT NULL DEFAULT 'active';
ALTER TABLE `product` ADD COLUMN IF NOT EXISTS `sold_date` DATETIME NULL;

ALTER TABLE `product` MODIFY `title` VARCHAR(100) NOT NULL;
ALTER TABLE `product` MODIFY `description` TEXT NOT NULL;


-- ----------------------------------------------------------------------------
-- 4. auth_tokens: ONE table shared by function/remember_me.php
--    (token_type='remember_me') and function/password_reset.php
--    (token_type='password_reset'). Both use exactly:
--    id, user_id, selector, hashed_validator, expires, token_type,
--    user_agent, ip_address.
--    selector: 32 hex chars (remember-me) / 16 hex chars (reset) -> VARCHAR(64)
--    hashed_validator: password_hash() output -> VARCHAR(255)
--    expires: 'Y-m-d H:i:s' string, compared with NOW() -> DATETIME
--    user_agent: full HTTP_USER_AGENT, can exceed 255 chars -> VARCHAR(512)
--    ip_address: REMOTE_ADDR, IPv6-safe -> VARCHAR(45)
--    created_at is not read by the code; kept for housekeeping/debugging.
--    No FOREIGN KEY: `users` is MyISAM in the dump, so an FK to it would fail.
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `auth_tokens` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `user_id` INT NOT NULL,
    `selector` VARCHAR(64) NOT NULL,
    `hashed_validator` VARCHAR(255) NOT NULL,
    `expires` DATETIME NOT NULL,
    `token_type` VARCHAR(20) NOT NULL,
    `user_agent` VARCHAR(512) NULL,
    `ip_address` VARCHAR(45) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_auth_tokens_selector_type` (`selector`, `token_type`),
    KEY `idx_auth_tokens_user_type` (`user_id`, `token_type`),
    KEY `idx_auth_tokens_expires` (`expires`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ----------------------------------------------------------------------------
-- 5. user_reports: columns dashboard/api/getUserReports.php actually reads
--    from `user_reports ur`: report_id, reported_user_id, reporter_id,
--    report_type (exposed as "reason"), description, report_date (ORDER BY +
--    exposed as "date"), status (pending/investigating/resolved/dismissed),
--    evidence (JSON-decoded), admin_notes. Note the API uses report_date,
--    not created_at. No code INSERTs reports yet, so defaults are chosen to
--    match the API's status vocabulary. No FK (users is MyISAM in the dump).
-- ----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `user_reports` (
    `report_id` INT NOT NULL AUTO_INCREMENT,
    `reported_user_id` INT NOT NULL,
    `reporter_id` INT NOT NULL,
    `report_type` VARCHAR(50) NOT NULL DEFAULT 'other',
    `description` TEXT NULL,
    `evidence` TEXT NULL,
    `admin_notes` TEXT NULL,
    `status` VARCHAR(20) NOT NULL DEFAULT 'pending',
    `report_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`report_id`),
    KEY `idx_user_reports_reported` (`reported_user_id`),
    KEY `idx_user_reports_reporter` (`reporter_id`),
    KEY `idx_user_reports_status` (`status`),
    KEY `idx_user_reports_date` (`report_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ----------------------------------------------------------------------------
-- 6. Seed-data fixes (idempotent: each UPDATE only matches the old value /
--    already-expired rows, so re-running changes nothing further except
--    pushing still-expired approved ads out another year from run date).
-- ----------------------------------------------------------------------------

-- Dump seed: id 5 = 'Electrics and Electronics', id 13 = 'RealState'.
UPDATE `category` SET `categoryname` = 'Electronics'
 WHERE `id` = 5 AND `categoryname` LIKE 'Electrics%';

UPDATE `category` SET `categoryname` = 'Real Estate'
 WHERE `id` = 13 AND `categoryname` = 'RealState';

-- Seeded approved ads all expired years ago; give them a year from now so
-- listings/search have something to show.
UPDATE `product`
   SET `expiredate` = DATE_ADD(NOW(), INTERVAL 1 YEAR)
 WHERE `approve` = 1 AND `expiredate` < NOW();


-- ----------------------------------------------------------------------------
-- 7. total_category_item / total_subcat_item:
--    In buynsell.sql these are VIEWs (per-category / per-subcategory product
--    counts); the view definitions could not import on InfinityFree, leaving
--    empty placeholder tables on the live DB. A repo-wide grep (2026-12-15)
--    finds NO PHP code referencing either name, so nothing needs them.
--    Deliberately NOT recreated here (no VIEWs -- denied/unreliable on free
--    hosting, and no code reads them). The empty placeholder tables on the
--    live DB are safe to ignore, or drop manually if wanted:
--      -- DROP TABLE IF EXISTS `total_category_item`;
--      -- DROP TABLE IF EXISTS `total_subcat_item`;
--    If counts are ever needed, query product directly, e.g.
--      SELECT categoryid, COUNT(*) AS totalitem FROM product
--       GROUP BY categoryid;
-- ----------------------------------------------------------------------------

-- End of migration.
