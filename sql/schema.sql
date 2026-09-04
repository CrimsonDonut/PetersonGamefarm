-- =========================================================
-- Peterson Gamefarm — MySQL / MariaDB schema
-- (converted from the original PostgreSQL version — see notes below
-- for what changed, in case you're comparing against old docs)
-- =========================================================
-- Replaces:
--   includes/bloodlines-data.php   (hardcoded PHP array)
--   data/videos.json               (flat JSON file)
--
-- Deliberately NOT included, per site scope:
--   stock / inventory tables  — site is a marketing/attraction site,
--                                not an online store; no price or
--                                availability is shown publicly.
--   inquiries table            — "Inquire Now" links straight out to
--                                the Facebook Page; the site itself
--                                never collects or stores lead data.
--
-- CONVERSION NOTES (Postgres -> MySQL):
--   SERIAL              -> INT AUTO_INCREMENT
--   TIMESTAMPTZ / now()  -> DATETIME / CURRENT_TIMESTAMP
--   updated_at trigger   -> replaced with "ON UPDATE CURRENT_TIMESTAMP"
--                           (MySQL supports this natively, no trigger needed)
--   INSERT ... RETURNING id  -> not used here; the PHP layer now
--                           calls PDO::lastInsertId() instead
--   ON CONFLICT DO NOTHING  -> INSERT IGNORE
--   TEXT columns no longer have DEFAULT '' (older MySQL/MariaDB
--   versions don't allow defaults on TEXT/BLOB columns) — the PHP
--   layer already always supplies a value, so this is safe.
-- =========================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS bloodlines (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    slug             VARCHAR(80)  NOT NULL UNIQUE,
    name             VARCHAR(120) NOT NULL,
    generation       VARCHAR(40)  NOT NULL DEFAULT '',
    summary          TEXT         NOT NULL,
    intro            TEXT         NOT NULL,
    source           VARCHAR(120) NOT NULL DEFAULT '',
    primary_traits   VARCHAR(160) NOT NULL DEFAULT '',
    base_cross       VARCHAR(120) NOT NULL DEFAULT '',
    image_url        VARCHAR(255) NULL,
    breeding_status  VARCHAR(60)  NOT NULL DEFAULT 'Active Breeding',
    is_featured      TINYINT(1)   NOT NULL DEFAULT 0,
    sort_order       INT          NOT NULL DEFAULT 0,
    created_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- The "Story" paragraphs on a bloodline's detail page (one row per paragraph)
CREATE TABLE IF NOT EXISTS bloodline_story (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    bloodline_id     INT NOT NULL,
    paragraph_order  INT NOT NULL DEFAULT 0,
    content          TEXT NOT NULL,
    CONSTRAINT fk_story_bloodline FOREIGN KEY (bloodline_id) REFERENCES bloodlines(id) ON DELETE CASCADE,
    INDEX idx_bloodline_story_bloodline_id (bloodline_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- The "Performance Traits" cards on a bloodline's detail page
CREATE TABLE IF NOT EXISTS bloodline_traits (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    bloodline_id     INT NOT NULL,
    icon             VARCHAR(60)  NOT NULL DEFAULT 'bi-award-fill',  -- Bootstrap Icons class
    title            VARCHAR(80)  NOT NULL,
    description      TEXT         NOT NULL,
    sort_order       INT          NOT NULL DEFAULT 0,
    CONSTRAINT fk_traits_bloodline FOREIGN KEY (bloodline_id) REFERENCES bloodlines(id) ON DELETE CASCADE,
    INDEX idx_bloodline_traits_bloodline_id (bloodline_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Manually curated Facebook videos (replaces data/videos.json)
CREATE TABLE IF NOT EXISTS videos (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    category     VARCHAR(20) NOT NULL,
    permalink    TEXT        NOT NULL,
    title        TEXT        NOT NULL,   -- Facebook captions can run long; no arbitrary cap
    thumb_url    TEXT,
    meta_label   TEXT        NOT NULL,
    duration     VARCHAR(10)  NOT NULL DEFAULT '',
    added_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_video_category CHECK (category IN ('brooding', 'ranging', 'training', 'shorts')),
    INDEX idx_videos_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- Seed data — migrated from the original includes/bloodlines-data.php
-- =========================================================

INSERT IGNORE INTO bloodlines (slug, name, generation, summary, intro, source, primary_traits, base_cross, breeding_status, is_featured, sort_order)
VALUES
('ironclad-kelso', 'Ironclad Kelso', 'Generation V',
 'Examine the foundational sires that define our registry. Each profile represents generations of ruthless selection and proven dominance.',
 'Examine the foundational sires that define our registry. Each profile represents generations of ruthless selection and proven dominance. The Ironclad Kelso is the epitome of raw power and calculated aggression.',
 'Original Peterson Stock', 'Power, Intelligence, Endurance', 'Kelso x Hatch', 'Active Breeding', 1, 1),

('midnight-hatch', 'Midnight Hatch', 'Generation VII',
 'Renowned for their devastating ground game and sheer physical resilience. A lineage built on pure survival instincts.',
 'Renowned for their devastating ground game and sheer physical resilience, the Midnight Hatch is a lineage built on pure survival instincts and relentless forward pressure.',
 'Original Peterson Stock', 'Resilience, Ground Game, Durability', 'Hatch x Roundhead', 'Active Breeding', 1, 2),

('solar-sweater', 'Solar Sweater', 'Generation IV',
 'Rapid, precise, and highly aggressive. The Solar line dictates the pace of any encounter with terrifying speed.',
 'Rapid, precise, and highly aggressive, the Solar Sweater line dictates the pace of any encounter with terrifying speed and razor-sharp precision.',
 'Original Peterson Stock', 'Speed, Precision, Aggression', 'Sweater x Kelso', 'Active Breeding', 1, 3),

('crimson-roundhead', 'Crimson Roundhead', 'Generation VI',
 'Known for their devastating aerial attacks and incredible stamina. A classic line perfected for modern competition.',
 'Known for their devastating aerial attacks and incredible stamina, the Crimson Roundhead is a classic line perfected for modern competition.',
 'Original Peterson Stock', 'Aerial Attack, Stamina, Consistency', 'Roundhead x Kelso', 'Active Breeding', 0, 4);

INSERT INTO bloodline_story (bloodline_id, paragraph_order, content)
SELECT id, 1, 'The Ironclad Kelso bloodline was meticulously developed to create a bird that combines devastating striking power with an unbreakable will. Originating from carefully selected crosses of traditional Kelso lines with robust, heavy-hitting stocks, the goal was to eliminate any vulnerability in endurance.'
FROM bloodlines WHERE slug = 'ironclad-kelso'
UNION ALL
SELECT id, 2, 'Through decades of rigorous culling and breeding only the absolute elite, the modern Ironclad Kelso stands as a testament to uncompromising genetic selection. They are known for their intelligent fighting style, calculated aggression, and an ability to finish encounters decisively.'
FROM bloodlines WHERE slug = 'ironclad-kelso'

UNION ALL
SELECT id, 1, 'The Midnight Hatch bloodline was forged to dominate at close range. Bred from resilient, deep-gamed stock, every generation has been selected for its refusal to yield, no matter how the encounter unfolds.'
FROM bloodlines WHERE slug = 'midnight-hatch'
UNION ALL
SELECT id, 2, 'Where other lines rely on speed, Midnight Hatch relies on unrelenting pressure and physical resilience. Decades of controlled breeding have produced a bird that wears opponents down through sheer will and durability.'
FROM bloodlines WHERE slug = 'midnight-hatch'

UNION ALL
SELECT id, 1, 'The Solar Sweater bloodline was engineered around a single principle: speed wins fights. Every cross in this line was selected for explosive acceleration and pinpoint accuracy under pressure.'
FROM bloodlines WHERE slug = 'solar-sweater'
UNION ALL
SELECT id, 2, 'The result is a bird that sets the tempo from the opening moment, denying opponents the chance to establish their own rhythm. The Solar line remains one of the fastest, most precise bloodlines in the Peterson registry.'
FROM bloodlines WHERE slug = 'solar-sweater'

UNION ALL
SELECT id, 1, 'The Crimson Roundhead traces back to some of the most respected foundational stock in the sport, refined over generations to sharpen its natural aerial game and stamina.'
FROM bloodlines WHERE slug = 'crimson-roundhead'
UNION ALL
SELECT id, 2, 'Modern Crimson Roundheads combine the discipline of a classic bloodline with the conditioning standards of the Peterson program, producing a bird equally capable of a quick finish or a long, grinding contest.'
FROM bloodlines WHERE slug = 'crimson-roundhead';

INSERT INTO bloodline_traits (bloodline_id, icon, title, description, sort_order)
SELECT id, 'bi-lightning-charge-fill', 'Devastating Power', 'Renowned for their heavy-hitting strikes. The Ironclad Kelso delivers forceful, damaging blows designed to neutralize opponents quickly.', 1 FROM bloodlines WHERE slug = 'ironclad-kelso'
UNION ALL
SELECT id, 'bi-cpu-fill', 'Tactical Intelligence', 'They do not fight blindly. These birds exhibit calculated aggression, analyzing openings and exploiting weaknesses with precision.', 2 FROM bloodlines WHERE slug = 'ironclad-kelso'
UNION ALL
SELECT id, 'bi-activity', 'Unbreakable Stamina', 'Built for endurance. The Ironclad line maintains peak physical output long into an encounter, outlasting less conditioned adversaries.', 3 FROM bloodlines WHERE slug = 'ironclad-kelso'

UNION ALL
SELECT id, 'bi-shield-fill-check', 'Physical Resilience', 'Exceptionally durable, the Midnight Hatch absorbs punishment and keeps pressing forward when lesser birds would break.', 1 FROM bloodlines WHERE slug = 'midnight-hatch'
UNION ALL
SELECT id, 'bi-arrow-down-up', 'Ground Dominance', 'A devastating close-range game built on footwork and relentless forward pressure that overwhelms the opponent.', 2 FROM bloodlines WHERE slug = 'midnight-hatch'
UNION ALL
SELECT id, 'bi-moon-stars-fill', 'Survival Instinct', 'Generations of unforgiving selection have produced a bird with an unmatched instinct to endure and prevail.', 3 FROM bloodlines WHERE slug = 'midnight-hatch'

UNION ALL
SELECT id, 'bi-lightning-fill', 'Explosive Speed', 'Bred for terrifying acceleration, the Solar Sweater seizes the initiative in the opening seconds of any encounter.', 1 FROM bloodlines WHERE slug = 'solar-sweater'
UNION ALL
SELECT id, 'bi-crosshair', 'Pinpoint Precision', 'Every strike is calculated. This line converts speed into accurate, decisive shots that rarely miss their mark.', 2 FROM bloodlines WHERE slug = 'solar-sweater'
UNION ALL
SELECT id, 'bi-fire', 'Relentless Aggression', 'A high-tempo fighting style that keeps constant pressure on the opponent from bell to bell.', 3 FROM bloodlines WHERE slug = 'solar-sweater'

UNION ALL
SELECT id, 'bi-arrow-up-right-circle-fill', 'Aerial Attack', 'A devastating overhead game that lets the Crimson Roundhead close distance and strike from difficult angles.', 1 FROM bloodlines WHERE slug = 'crimson-roundhead'
UNION ALL
SELECT id, 'bi-heart-pulse-fill', 'Incredible Stamina', 'Conditioned for the long game, this line maintains its output well beyond where other bloodlines fade.', 2 FROM bloodlines WHERE slug = 'crimson-roundhead'
UNION ALL
SELECT id, 'bi-award-fill', 'Proven Consistency', 'A classic line perfected over generations, prized for delivering dependable performance fight after fight.', 3 FROM bloodlines WHERE slug = 'crimson-roundhead';

-- Migrated from the old data/videos.json (pre-database admin entries)
INSERT INTO videos (category, permalink, title, thumb_url, meta_label, duration, added_at) VALUES
('brooding', 'https://www.facebook.com/reel/4435841893335856', 'WPC Genesis 🐓MSblack 🐓Super Choco 🐓MSgrey 🐓Jet/Tornado 🐓Tornado', NULL, '', '30', '2026-08-21 12:08:45'),
('shorts', 'https://www.facebook.com/reel/1546138149882330', 'Gameness and Brutally Unlimited feet "Walang Aray! Pang pakunat ng aming mga bloodlines.." Peterson Gamefarm Peterson GF  #PGF #PGFkaliwete #makunatlines #jetsweater #jethatch #UNLIMITEDFEET', NULL, '', '12', '2026-08-27 03:38:42');
