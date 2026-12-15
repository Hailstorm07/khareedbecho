# KhareedBecho schema fix notes (2026-12-15)

Migration: `database/migrations/2026_12_15_fix_schema.sql` (MariaDB / InfinityFree).
Base dump: `buynsell.sql` inside `database/buynsell.zip` (2017 phpMyAdmin dump;
do not edit the zip).

## Fresh-deploy order

1. Create the MySQL database in the InfinityFree panel.
2. Import `buynsell.sql` (unzipped from `database/buynsell.zip`) via phpMyAdmin.
   The two `CREATE VIEW` statements at the end (`total_category_item`,
   `total_subcat_item`) may fail / leave empty placeholder tables — that is
   expected and harmless; no PHP code references either name (verified by
   repo-wide grep, 2026-12-15). Safe to ignore or drop the placeholders.
3. Run `database/migrations/2026_12_15_fix_schema.sql` in phpMyAdmin.
   It is idempotent where MariaDB allows (`ADD COLUMN IF NOT EXISTS`,
   `CREATE TABLE IF NOT EXISTS`, widening `MODIFY`s, guarded seed `UPDATE`s).
   The one plain statement, `ALTER TABLE users ADD PRIMARY KEY (id)`, errors
   harmlessly if the PK already exists — skip it and run the rest. Check the
   duplicate-id queries in the migration comments before that step.
4. Set the real DB credentials in `function/Database.php` defaults **on the
   server only** — never commit live credentials to the repo.
5. Create the admin manually. There is no default admin anymore (the old
   auto-created `admin` / `admin123` in `function/connection.php` must not be
   relied on; the seeded dump admins have plaintext passwords, see below).
   Generate a bcrypt hash first (e.g. in any PHP shell:
   `echo password_hash('YOUR_PASSWORD', PASSWORD_DEFAULT);`), then in
   phpMyAdmin:

   ```sql
   INSERT INTO `admin` (`firstname`, `lastname`, `username`, `email`, `password`, `group`)
   VALUES ('Admin', 'User', 'admin', 'you@example.com', '$2y$10$REPLACE_WITH_BCRYPT_HASH', '1');
   ```

   Replace the placeholder hash — never insert a plaintext password.
6. Upload the minimal root `.htaccess` and `images/.htaccess`. If an
   `uploads/` directory is created on the server, copy `images/.htaccess`
   into it too. Do not deploy `database/buynsell.zip` to a web-accessible
   path, or anyone can download the full DB dump.

## Live DB note

Part of the migration was already applied by hand on the live InfinityFree DB
on 2026-12-15: `users.password` widened to VARCHAR(255), `users.id` given
PRIMARY KEY + AUTO_INCREMENT, and `profile_picture` / `is_verified` /
`verification_token` added; `total_category_item` exists there as an empty
placeholder table. Running the migration file on that DB should therefore
only trip the `ADD PRIMARY KEY` statement (expected — skip it); everything
else is `IF NOT EXISTS` / widening / guarded and safe to re-run. The remaining
sections (product columns, `auth_tokens`, `user_reports`, seed fixes) still
need to be applied live.

## What the migration adds

- `users`: `profile_picture`, `is_verified`, `verification_token`,
  `token_expires` (needed by `function/email_verification.php`), password
  VARCHAR(40) → 255 (bcrypt hashes were being truncated), id PK + AUTO_INCREMENT.
- `admin`: password VARCHAR(40) → 255.
- `product`: `additional_images`, `phone`, `email` (adspost.php INSERT),
  `status` DEFAULT 'active' + `sold_date` (mark-as-sold.php / profile.php),
  title VARCHAR(40) → 100, description VARCHAR(200) → TEXT.
- `auth_tokens`: one shared table for `function/remember_me.php`
  (`token_type='remember_me'`) and `function/password_reset.php`
  (`token_type='password_reset'`), columns exactly as both files use them:
  `id, user_id, selector, hashed_validator, expires, token_type, user_agent,
  ip_address` (+ `created_at` housekeeping). Indexes on
  `(selector, token_type)`, `(user_id, token_type)`, `expires`.
- `user_reports`: columns `dashboard/api/getUserReports.php` reads:
  `report_id, reported_user_id, reporter_id, report_type, description,
  evidence, admin_notes, status, report_date` (the API uses `report_date`,
  not `created_at`). No code inserts reports yet.
- Seed fixes: category 5 `Electrics…` → `Electronics`, category 13
  `RealState` → `Real Estate`, approved-but-expired products extended 1 year.
- No VIEWs are created (unreliable/denied on free hosting, and unused).

## Known limits / mismatches to fix in PHP (not in this migration)

- **`is_verified` type clash:** the migration creates it as `TINYINT(1)`
  DEFAULT 0 (as applied live), but current PHP writes/checks `'N'`/`'Y'`
  (`config/signup_config.php` `DEFAULT_VERIFIED_STATUS='N'`,
  `function/email_verification.php`, `verification_notice.php`,
  `function/connection.php` declares `VARCHAR(1) DEFAULT 'N'`). Align one
  side — PHP to 0/1, or the column back to `VARCHAR(1) DEFAULT 'N'` — or
  email verification will not stick (and strict-mode inserts of `'N'` into a
  TINYINT can fail).
- `dashboard/api/getUserReports.php` also joins `users` on non-existent
  columns (`u1.user_id`, `profile_image`, `user_type`, `registration_date`;
  real: `id`, `profile_picture`, `usertype`, `registrationdate`) and counts
  blocked users via `users.status` (real: `blocked='Y'`). The `user_reports`
  table above matches the API's `ur.*` columns; the join side needs the PHP fix.
- `adspost.php` INSERT omits NOT-NULL-no-default product columns
  (`subareaid`, `approve`, `expiredate`), and `usersingup.php` omits
  `lastlogindate` (NOT NULL, no default in the dump) — strict-mode MariaDB
  will reject those inserts unless the PHP supplies them or defaults are added.
- `passwordsetting.php` is a legacy reset flow using its own
  `password_reset_tokens` table, which it creates itself at runtime; the
  migration deliberately does not duplicate it.
- **Mail:** InfinityFree restricts `mail()`, so verification and
  password-reset emails may not send (or land in spam). Token generation and
  storage work; delivery is the weak link.
- **Seeded passwords:** legacy seeded `users`/`admin` passwords in the dump
  are plaintext (e.g. `12345`) and will not verify against
  `password_verify()` bcrypt checks — those accounts effectively cannot log
  in until their password is reset/rehashed. Create fresh accounts instead.
- **Seeded product images** reference files that mostly are not in `images/`,
  so seeded listings may show broken images.
