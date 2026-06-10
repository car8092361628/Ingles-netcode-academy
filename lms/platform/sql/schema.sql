-- ============================================================
-- NETCODE ACADEMY LMS — PostgreSQL Database Schema
-- Version: 1.0 | Stack: PHP 8+ + PostgreSQL 14+
-- ============================================================

-- ============================================================
-- EXTENSIONS
-- ============================================================
CREATE EXTENSION IF NOT EXISTS "pgcrypto"; -- For UUID generation

-- ============================================================
-- ENUMS
-- ============================================================
CREATE TYPE user_role        AS ENUM ('student', 'instructor', 'admin');
CREATE TYPE cefr_level       AS ENUM ('A1', 'A2', 'B1', 'B2', 'C1', 'C2');
CREATE TYPE content_type     AS ENUM ('reading', 'video', 'dialogue', 'exercise', 'pronunciation', 'quiz');
CREATE TYPE question_type    AS ENUM ('multiple_choice', 'fill_blank', 'transformation', 'matching', 'production', 'error_correction');
CREATE TYPE progress_status  AS ENUM ('not_started', 'in_progress', 'completed');
CREATE TYPE enrollment_status AS ENUM ('active', 'completed', 'suspended', 'paused');
CREATE TYPE xp_source        AS ENUM ('lesson', 'quiz', 'level_exam', 'streak', 'bonus', 'badge', 'vocabulary');

-- ============================================================
-- TABLE: users
-- ============================================================
CREATE TABLE users (
    id              SERIAL PRIMARY KEY,
    uuid            UUID DEFAULT gen_random_uuid() UNIQUE NOT NULL,
    full_name       VARCHAR(120) NOT NULL,
    email           VARCHAR(180) UNIQUE NOT NULL,
    password_hash   VARCHAR(255) NOT NULL,
    role            user_role NOT NULL DEFAULT 'student',
    avatar_url      VARCHAR(500),
    country         VARCHAR(80),
    job_title       VARCHAR(120),
    is_active       BOOLEAN NOT NULL DEFAULT TRUE,
    email_verified  BOOLEAN NOT NULL DEFAULT FALSE,
    last_login_at   TIMESTAMPTZ,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_role  ON users(role);

-- ============================================================
-- TABLE: levels
-- (A1 through C2 — the six CEFR levels)
-- ============================================================
CREATE TABLE levels (
    id              SERIAL PRIMARY KEY,
    code            cefr_level UNIQUE NOT NULL,
    name            VARCHAR(80) NOT NULL,      -- e.g. "B2 Upper-Intermediate"
    description     TEXT,
    order_position  SMALLINT NOT NULL,          -- 1=A1 ... 6=C2
    total_modules   SMALLINT NOT NULL DEFAULT 10,
    xp_to_complete  INTEGER NOT NULL DEFAULT 0, -- Total XP available in level
    color_hex       VARCHAR(7) DEFAULT '#4F46E5' -- UI accent color per level
);

INSERT INTO levels (code, name, description, order_position, xp_to_complete, color_hex) VALUES
    ('A1', 'A1 Beginner',          'Basic IT vocabulary and Present Simple',                    1, 2000, '#10B981'),
    ('A2', 'A2 Elementary',         'Past tenses, conditionals, workplace emails',               2, 2400, '#3B82F6'),
    ('B1', 'B1 Intermediate',       'Passive voice, reported speech, professional writing',      3, 3000, '#8B5CF6'),
    ('B2', 'B2 Upper-Intermediate', 'Advanced grammar, nominalisations, board-level language',   4, 3400, '#F59E0B'),
    ('C1', 'C1 Advanced',           'Discourse analysis, rhetoric, executive communication',     5, 4400, '#EF4444'),
    ('C2', 'C2 Proficiency',        'Full linguistic mastery, CPE preparation',                  6, 5600, '#EC4899');

-- ============================================================
-- TABLE: modules
-- (10 per level = 60 total, M01-M60)
-- ============================================================
CREATE TABLE modules (
    id              SERIAL PRIMARY KEY,
    level_id        INTEGER NOT NULL REFERENCES levels(id) ON DELETE CASCADE,
    module_number   SMALLINT NOT NULL,          -- 1-10 within the level
    code            VARCHAR(10) NOT NULL UNIQUE, -- M01, M02 … M60
    title           VARCHAR(200) NOT NULL,
    description     TEXT,
    order_position  SMALLINT NOT NULL,           -- global 1-60
    total_lessons   SMALLINT NOT NULL DEFAULT 4,
    quiz_questions  SMALLINT NOT NULL DEFAULT 25,
    quiz_pass_score SMALLINT NOT NULL DEFAULT 70, -- % to pass
    xp_per_lesson   SMALLINT NOT NULL DEFAULT 50,
    xp_quiz_pass    SMALLINT NOT NULL DEFAULT 150,
    xp_quiz_perfect SMALLINT NOT NULL DEFAULT 200,
    is_published    BOOLEAN NOT NULL DEFAULT TRUE,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_modules_level   ON modules(level_id);
CREATE INDEX idx_modules_order   ON modules(order_position);

-- Seed all 60 modules (abbreviated — full data would be populated via migration)
INSERT INTO modules (level_id, module_number, code, title, order_position) VALUES
    -- A1 (level_id=1)
    (1, 1,  'M01', 'Hello World — IT Introductions',           1),
    (1, 2,  'M02', 'Who Are You? — Profiles & Possessives',    2),
    (1, 3,  'M03', 'My World — There is / There are',          3),
    (1, 4,  'M04', 'Numbers and Time',                          4),
    (1, 5,  'M05', 'Family and Friends',                        5),
    (1, 6,  'M06', 'Daily Routines',                            6),
    (1, 7,  'M07', 'Food and Drink',                            7),
    (1, 8,  'M08', 'Shopping — Comparatives & Superlatives',   8),
    (1, 9,  'M09', 'Getting Around — CAN & Directions',        9),
    (1,10,  'M10', 'A1 Review and Final Exam',                 10),
    -- A2 (level_id=2)
    (2, 1,  'M11', 'Past and Present — Regular Past Simple',   11),
    (2, 2,  'M12', 'What Happened? — Irregular Verbs',         12),
    (2, 3,  'M13', 'In Progress — Past Continuous',            13),
    (2, 4,  'M14', 'Have You Ever? — Present Perfect',         14),
    (2, 5,  'M15', 'Future Plans — Will vs Going To',          15),
    (2, 6,  'M16', 'Tech Support — Phone English',             16),
    (2, 7,  'M17', 'At the Office — Must / Should',            17),
    (2, 8,  'M18', 'Problem Solving — Conditionals',           18),
    (2, 9,  'M19', 'Working Online — Remote Work Language',    19),
    (2,10,  'M20', 'A2 Review and Final Exam',                 20),
    -- B1 (level_id=3)
    (3, 1,  'M21', 'Experience and Opinion — Present Perfect', 21),
    (3, 2,  'M22', 'Cause and Effect — Passive Voice',         22),
    (3, 3,  'M23', 'Reporting and Summarising',                23),
    (3, 4,  'M24', 'What If? — Second Conditional',            24),
    (3, 5,  'M25', 'Getting the Job — Interviews & CVs',       25),
    (3, 6,  'M26', 'Networking — Relative Clauses',            26),
    (3, 7,  'M27', 'Right and Wrong — Modal Deduction',        27),
    (3, 8,  'M28', 'Tech Talks — Gerunds vs Infinitives',      28),
    (3, 9,  'M29', 'Writing for Work — Incident Reports',      29),
    (3,10,  'M30', 'B1 Review and Final Exam',                 30),
    -- B2 (level_id=4)
    (4, 1,  'M31', 'Advanced Conditionals',                    31),
    (4, 2,  'M32', 'Power Language — Inversion & Cleft',       32),
    (4, 3,  'M33', 'Professional Precision — Nominalisation',  33),
    (4, 4,  'M34', 'Advanced Passive Structures',              34),
    (4, 5,  'M35', 'Advanced Modal Verbs',                     35),
    (4, 6,  'M36', 'Participle Clauses',                       36),
    (4, 7,  'M37', 'Advanced Vocabulary & Collocations',       37),
    (4, 8,  'M38', 'Subjunctive & Formal Structures',          38),
    (4, 9,  'M39', 'B2 Certification Preparation',             39),
    (4,10,  'M40', 'B2 Review and Final Exam',                 40),
    -- C1 (level_id=5)
    (5, 1,  'M41', 'Discourse and Text Architecture',          41),
    (5, 2,  'M42', 'Advanced Rhetoric and Persuasion',         42),
    (5, 3,  'M43', 'C1 Grammar — Advanced Structures',         43),
    (5, 4,  'M44', 'Academic and Technical Writing',           44),
    (5, 5,  'M45', 'Advanced Listening & Spoken Interaction',  45),
    (5, 6,  'M46', 'C1 Vocabulary — Precision & Register',     46),
    (5, 7,  'M47', 'Presentations & High-Stakes Communication',47),
    (5, 8,  'M48', 'C1 Certification Preparation',             48),
    (5, 9,  'M49', 'Advanced Professional English',            49),
    (5,10,  'M50', 'C1 Review and Final Exam',                 50),
    -- C2 (level_id=6)
    (6, 1,  'M51', 'C2 Linguistic Mastery',                    51),
    (6, 2,  'M52', 'C2 Writing — Complex Genres',              52),
    (6, 3,  'M53', 'C2 Oral Proficiency',                      53),
    (6, 4,  'M54', 'C2 Error Elimination & Self-Editing',      54),
    (6, 5,  'M55', 'CPE Cambridge Proficiency Preparation',    55),
    (6, 6,  'M56', 'C2 Leadership English',                    56),
    (6, 7,  'M57', 'English for Global Tech Teams',            57),
    (6, 8,  'M58', 'Emerging Technology English',              58),
    (6, 9,  'M59', 'C2 Complete Mastery Review',               59),
    (6,10,  'M60', 'C2 Proficiency Final Exam',                60);

-- ============================================================
-- TABLE: lessons
-- (4 per module = ~240 lessons)
-- ============================================================
CREATE TABLE lessons (
    id              SERIAL PRIMARY KEY,
    module_id       INTEGER NOT NULL REFERENCES modules(id) ON DELETE CASCADE,
    title           VARCHAR(200) NOT NULL,
    content_type    content_type NOT NULL DEFAULT 'reading',
    content_body    TEXT,          -- Markdown/HTML content
    audio_url       VARCHAR(500),  -- Link to audio file
    video_url       VARCHAR(500),  -- Link to video file
    order_position  SMALLINT NOT NULL,
    xp_reward       SMALLINT NOT NULL DEFAULT 50,
    duration_min    SMALLINT DEFAULT 15, -- Estimated minutes
    is_published    BOOLEAN NOT NULL DEFAULT TRUE,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_lessons_module ON lessons(module_id);

-- ============================================================
-- TABLE: questions
-- (Question bank — used in both exercises and quizzes)
-- ============================================================
CREATE TABLE questions (
    id              SERIAL PRIMARY KEY,
    module_id       INTEGER NOT NULL REFERENCES modules(id) ON DELETE CASCADE,
    lesson_id       INTEGER REFERENCES lessons(id) ON DELETE SET NULL,
    question_text   TEXT NOT NULL,
    question_type   question_type NOT NULL,
    difficulty      SMALLINT NOT NULL DEFAULT 2 CHECK (difficulty BETWEEN 1 AND 5),
    points          SMALLINT NOT NULL DEFAULT 4,
    explanation     TEXT,           -- Shown after answering
    audio_url       VARCHAR(500),   -- For listening questions
    image_url       VARCHAR(500),   -- For visual questions
    is_quiz_question BOOLEAN NOT NULL DEFAULT TRUE,  -- Appears in module quiz
    is_active       BOOLEAN NOT NULL DEFAULT TRUE,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_questions_module ON questions(module_id);
CREATE INDEX idx_questions_quiz   ON questions(is_quiz_question) WHERE is_quiz_question = TRUE;

-- ============================================================
-- TABLE: question_options
-- (Multiple choice / matching options)
-- ============================================================
CREATE TABLE question_options (
    id              SERIAL PRIMARY KEY,
    question_id     INTEGER NOT NULL REFERENCES questions(id) ON DELETE CASCADE,
    option_text     TEXT NOT NULL,
    is_correct      BOOLEAN NOT NULL DEFAULT FALSE,
    order_position  SMALLINT NOT NULL DEFAULT 1,
    feedback        TEXT    -- Specific feedback for this option
);

CREATE INDEX idx_qoptions_question ON question_options(question_id);

-- ============================================================
-- TABLE: enrollments
-- (Which student is enrolled in which level)
-- ============================================================
CREATE TABLE enrollments (
    id              SERIAL PRIMARY KEY,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    level_id        INTEGER NOT NULL REFERENCES levels(id) ON DELETE CASCADE,
    status          enrollment_status NOT NULL DEFAULT 'active',
    enrolled_at     TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    completed_at    TIMESTAMPTZ,
    UNIQUE(user_id, level_id)
);

CREATE INDEX idx_enrollments_user  ON enrollments(user_id);
CREATE INDEX idx_enrollments_level ON enrollments(level_id);

-- ============================================================
-- TABLE: user_module_progress
-- (Tracks completion of each module per student)
-- ============================================================
CREATE TABLE user_module_progress (
    id                  SERIAL PRIMARY KEY,
    user_id             INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    module_id           INTEGER NOT NULL REFERENCES modules(id) ON DELETE CASCADE,
    status              progress_status NOT NULL DEFAULT 'not_started',
    lessons_completed   SMALLINT NOT NULL DEFAULT 0,
    quiz_passed         BOOLEAN NOT NULL DEFAULT FALSE,
    quiz_best_score     SMALLINT,       -- Best % score achieved
    quiz_attempts_count SMALLINT NOT NULL DEFAULT 0,
    xp_earned           SMALLINT NOT NULL DEFAULT 0,
    started_at          TIMESTAMPTZ,
    completed_at        TIMESTAMPTZ,
    updated_at          TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    UNIQUE(user_id, module_id)
);

CREATE INDEX idx_ump_user   ON user_module_progress(user_id);
CREATE INDEX idx_ump_module ON user_module_progress(module_id);
CREATE INDEX idx_ump_status ON user_module_progress(status);

-- ============================================================
-- TABLE: user_lesson_progress
-- ============================================================
CREATE TABLE user_lesson_progress (
    id              SERIAL PRIMARY KEY,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    lesson_id       INTEGER NOT NULL REFERENCES lessons(id) ON DELETE CASCADE,
    status          progress_status NOT NULL DEFAULT 'not_started',
    time_spent_sec  INTEGER NOT NULL DEFAULT 0,
    completed_at    TIMESTAMPTZ,
    UNIQUE(user_id, lesson_id)
);

CREATE INDEX idx_ulp_user   ON user_lesson_progress(user_id);
CREATE INDEX idx_ulp_lesson ON user_lesson_progress(lesson_id);

-- ============================================================
-- TABLE: quiz_attempts
-- (Each time a student takes a module quiz)
-- ============================================================
CREATE TABLE quiz_attempts (
    id              SERIAL PRIMARY KEY,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    module_id       INTEGER NOT NULL REFERENCES modules(id) ON DELETE CASCADE,
    attempt_number  SMALLINT NOT NULL DEFAULT 1,
    score_pct       NUMERIC(5,2),       -- 0.00 - 100.00
    points_earned   SMALLINT,
    points_possible SMALLINT,
    passed          BOOLEAN,
    time_taken_sec  INTEGER,
    started_at      TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    completed_at    TIMESTAMPTZ
);

CREATE INDEX idx_qa_user   ON quiz_attempts(user_id);
CREATE INDEX idx_qa_module ON quiz_attempts(module_id);

-- ============================================================
-- TABLE: quiz_answers
-- (Individual question answers within a quiz attempt)
-- ============================================================
CREATE TABLE quiz_answers (
    id              SERIAL PRIMARY KEY,
    attempt_id      INTEGER NOT NULL REFERENCES quiz_attempts(id) ON DELETE CASCADE,
    question_id     INTEGER NOT NULL REFERENCES questions(id) ON DELETE CASCADE,
    user_answer     TEXT,           -- Free text OR option ID
    selected_option INTEGER REFERENCES question_options(id) ON DELETE SET NULL,
    is_correct      BOOLEAN,
    points_earned   SMALLINT NOT NULL DEFAULT 0,
    answered_at     TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_qanswers_attempt  ON quiz_answers(attempt_id);
CREATE INDEX idx_qanswers_question ON quiz_answers(question_id);

-- ============================================================
-- TABLE: user_xp
-- (Aggregate XP per user — denormalised for fast reads)
-- ============================================================
CREATE TABLE user_xp (
    id              SERIAL PRIMARY KEY,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE UNIQUE,
    total_xp        INTEGER NOT NULL DEFAULT 0,
    rank_name       VARCHAR(60) NOT NULL DEFAULT 'Digital Learner',
    rank_number     SMALLINT NOT NULL DEFAULT 1,
    current_streak  SMALLINT NOT NULL DEFAULT 0,    -- Days in a row
    longest_streak  SMALLINT NOT NULL DEFAULT 0,
    last_activity   DATE,
    updated_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

-- ============================================================
-- TABLE: xp_transactions
-- (Audit trail for every XP gain)
-- ============================================================
CREATE TABLE xp_transactions (
    id              SERIAL PRIMARY KEY,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    amount          SMALLINT NOT NULL,
    source          xp_source NOT NULL,
    source_id       INTEGER,    -- ID of the lesson/quiz/etc.
    description     VARCHAR(200),
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_xp_user    ON xp_transactions(user_id);
CREATE INDEX idx_xp_created ON xp_transactions(created_at);

-- ============================================================
-- TABLE: badges
-- (Achievements students can earn)
-- ============================================================
CREATE TABLE badges (
    id              SERIAL PRIMARY KEY,
    code            VARCHAR(60) UNIQUE NOT NULL,
    name            VARCHAR(120) NOT NULL,
    description     TEXT,
    icon            VARCHAR(10) NOT NULL DEFAULT '🏅', -- Emoji or icon name
    xp_bonus        SMALLINT NOT NULL DEFAULT 0,
    condition_type  VARCHAR(60),    -- 'level_complete', 'streak_7', 'perfect_quiz', etc.
    condition_value INTEGER         -- Threshold value for condition
);

INSERT INTO badges (code, name, description, icon, xp_bonus, condition_type, condition_value) VALUES
    ('first_module',    'First Steps',          'Completed your first module',              '🌱', 50,  'modules_completed', 1),
    ('a1_complete',     'A1 Graduate',          'Completed all A1 modules',                 '🟢', 200, 'level_complete_A1', NULL),
    ('a2_complete',     'A2 Graduate',          'Completed all A2 modules',                 '🔵', 250, 'level_complete_A2', NULL),
    ('b1_complete',     'B1 Graduate',          'Completed all B1 modules',                 '🟣', 300, 'level_complete_B1', NULL),
    ('b2_complete',     'B2 Graduate',          'Completed all B2 modules',                 '🟡', 400, 'level_complete_B2', NULL),
    ('c1_complete',     'C1 Graduate',          'Completed all C1 modules',                 '🔴', 500, 'level_complete_C1', NULL),
    ('c2_complete',     'C2 Master',            'Achieved English Proficiency',             '👑', 800, 'level_complete_C2', NULL),
    ('perfect_quiz',    'Perfect Score',        'Got 100% on any module quiz',              '💯', 100, 'quiz_perfect',     NULL),
    ('streak_7',        'Week Warrior',         '7-day learning streak',                    '🔥', 100, 'streak',           7),
    ('streak_30',       'Monthly Dedication',   '30-day learning streak',                   '⚡', 300, 'streak',           30),
    ('speed_learner',   'Speed Learner',        'Completed a module in under 2 hours',      '🚀', 150, 'module_speed',     120),
    ('vocab_500',       'Vocabulary Builder',   'Reviewed 500 vocabulary words',            '📚', 200, 'vocab_reviewed',   500);

-- ============================================================
-- TABLE: user_badges
-- ============================================================
CREATE TABLE user_badges (
    id              SERIAL PRIMARY KEY,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    badge_id        INTEGER NOT NULL REFERENCES badges(id) ON DELETE CASCADE,
    earned_at       TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    UNIQUE(user_id, badge_id)
);

CREATE INDEX idx_ubadges_user ON user_badges(user_id);

-- ============================================================
-- TABLE: vocabulary_progress
-- (Spaced Repetition System — SRS per word per user)
-- ============================================================
CREATE TABLE vocabulary_progress (
    id              SERIAL PRIMARY KEY,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    module_id       INTEGER REFERENCES modules(id) ON DELETE SET NULL,
    word            VARCHAR(120) NOT NULL,
    translation     VARCHAR(120),
    level_code      cefr_level NOT NULL,
    -- SRS fields (SM-2 algorithm)
    repetitions     SMALLINT NOT NULL DEFAULT 0,
    ease_factor     NUMERIC(4,2) NOT NULL DEFAULT 2.50,
    interval_days   SMALLINT NOT NULL DEFAULT 1,
    due_date        DATE NOT NULL DEFAULT CURRENT_DATE,
    last_reviewed   TIMESTAMPTZ,
    UNIQUE(user_id, word)
);

CREATE INDEX idx_vocab_user    ON vocabulary_progress(user_id);
CREATE INDEX idx_vocab_due     ON vocabulary_progress(user_id, due_date);

-- ============================================================
-- TABLE: user_settings
-- ============================================================
CREATE TABLE user_settings (
    user_id             INTEGER PRIMARY KEY REFERENCES users(id) ON DELETE CASCADE,
    daily_goal_min      SMALLINT NOT NULL DEFAULT 20,   -- Minutes per day
    reminder_time       TIME,
    ui_language         VARCHAR(5) NOT NULL DEFAULT 'es', -- es = Spanish UI
    email_notifications BOOLEAN NOT NULL DEFAULT TRUE,
    show_ipa            BOOLEAN NOT NULL DEFAULT TRUE,
    updated_at          TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

-- ============================================================
-- VIEWS — Useful queries pre-packaged
-- ============================================================

-- Student overview: total progress across all levels
CREATE VIEW v_student_overview AS
SELECT
    u.id                AS user_id,
    u.full_name,
    u.email,
    ux.total_xp,
    ux.rank_name,
    ux.current_streak,
    COUNT(DISTINCT ump.module_id) FILTER (WHERE ump.status = 'completed')  AS modules_completed,
    COUNT(DISTINCT ump.module_id) FILTER (WHERE ump.status = 'in_progress') AS modules_in_progress,
    COUNT(DISTINCT ump.module_id)                                            AS modules_touched,
    ROUND(
        COUNT(DISTINCT ump.module_id) FILTER (WHERE ump.status = 'completed')::NUMERIC / 60 * 100,
        1
    )                   AS pct_program_complete
FROM users u
LEFT JOIN user_xp ux         ON ux.user_id = u.id
LEFT JOIN user_module_progress ump ON ump.user_id = u.id
WHERE u.role = 'student'
GROUP BY u.id, u.full_name, u.email, ux.total_xp, ux.rank_name, ux.current_streak;

-- Level progress per student
CREATE VIEW v_level_progress AS
SELECT
    u.id                AS user_id,
    l.code              AS level_code,
    l.name              AS level_name,
    l.order_position,
    l.color_hex,
    COUNT(DISTINCT m.id)                                                            AS total_modules,
    COUNT(DISTINCT ump.module_id) FILTER (WHERE ump.status = 'completed')          AS completed_modules,
    COUNT(DISTINCT ump.module_id) FILTER (WHERE ump.status = 'in_progress')        AS in_progress_modules,
    COALESCE(SUM(ump.xp_earned), 0)                                                AS xp_earned,
    ROUND(
        COUNT(DISTINCT ump.module_id) FILTER (WHERE ump.status = 'completed')::NUMERIC
        / COUNT(DISTINCT m.id) * 100,
        1
    )                   AS pct_complete
FROM users u
CROSS JOIN levels l
JOIN modules m ON m.level_id = l.id
LEFT JOIN user_module_progress ump ON ump.user_id = u.id AND ump.module_id = m.id
WHERE u.role = 'student'
GROUP BY u.id, l.id, l.code, l.name, l.order_position, l.color_hex;

-- ============================================================
-- FUNCTION: award_xp()
-- Inserts an XP transaction and updates user_xp aggregate
-- ============================================================
CREATE OR REPLACE FUNCTION award_xp(
    p_user_id   INTEGER,
    p_amount    SMALLINT,
    p_source    xp_source,
    p_source_id INTEGER DEFAULT NULL,
    p_desc      VARCHAR(200) DEFAULT NULL
) RETURNS void AS $$
DECLARE
    v_new_total INTEGER;
    v_rank_name VARCHAR(60);
    v_rank_num  SMALLINT;
BEGIN
    -- Insert transaction record
    INSERT INTO xp_transactions (user_id, amount, source, source_id, description)
    VALUES (p_user_id, p_amount, p_source, p_source_id, p_desc);

    -- Upsert user_xp aggregate
    INSERT INTO user_xp (user_id, total_xp, last_activity)
    VALUES (p_user_id, p_amount, CURRENT_DATE)
    ON CONFLICT (user_id) DO UPDATE
        SET total_xp      = user_xp.total_xp + p_amount,
            last_activity = CURRENT_DATE,
            updated_at    = NOW();

    -- Get new total
    SELECT total_xp INTO v_new_total FROM user_xp WHERE user_id = p_user_id;

    -- Calculate rank
    SELECT
        CASE
            WHEN v_new_total <  500   THEN 'Digital Learner'
            WHEN v_new_total <  1500  THEN 'Code Apprentice'
            WHEN v_new_total <  3000  THEN 'Script Junior'
            WHEN v_new_total <  5500  THEN 'Debug Specialist'
            WHEN v_new_total <  8500  THEN 'Network Engineer'
            WHEN v_new_total <  12000 THEN 'Security Analyst'
            WHEN v_new_total <  15500 THEN 'Cloud Architect'
            WHEN v_new_total <  18500 THEN 'DevOps Senior'
            WHEN v_new_total <  20800 THEN 'Tech Lead'
            ELSE                           'English Master C2'
        END,
        CASE
            WHEN v_new_total <  500   THEN 1
            WHEN v_new_total <  1500  THEN 2
            WHEN v_new_total <  3000  THEN 3
            WHEN v_new_total <  5500  THEN 4
            WHEN v_new_total <  8500  THEN 5
            WHEN v_new_total <  12000 THEN 6
            WHEN v_new_total <  15500 THEN 7
            WHEN v_new_total <  18500 THEN 8
            WHEN v_new_total <  20800 THEN 9
            ELSE                           10
        END
    INTO v_rank_name, v_rank_num;

    UPDATE user_xp
    SET rank_name = v_rank_name, rank_number = v_rank_num
    WHERE user_id = p_user_id;
END;
$$ LANGUAGE plpgsql;

-- ============================================================
-- FUNCTION: update_streak()
-- Called on any learning activity; maintains daily streak
-- ============================================================
CREATE OR REPLACE FUNCTION update_streak(p_user_id INTEGER) RETURNS void AS $$
DECLARE
    v_last DATE;
    v_streak SMALLINT;
BEGIN
    SELECT last_activity, current_streak
    INTO v_last, v_streak
    FROM user_xp WHERE user_id = p_user_id;

    IF v_last IS NULL THEN
        UPDATE user_xp SET current_streak = 1, last_activity = CURRENT_DATE
        WHERE user_id = p_user_id;
    ELSIF v_last = CURRENT_DATE THEN
        NULL; -- Already updated today, no change
    ELSIF v_last = CURRENT_DATE - 1 THEN
        -- Consecutive day
        UPDATE user_xp
        SET current_streak  = current_streak + 1,
            longest_streak  = GREATEST(longest_streak, current_streak + 1),
            last_activity   = CURRENT_DATE
        WHERE user_id = p_user_id;
    ELSE
        -- Streak broken
        UPDATE user_xp
        SET current_streak = 1, last_activity = CURRENT_DATE
        WHERE user_id = p_user_id;
    END IF;
END;
$$ LANGUAGE plpgsql;

-- ============================================================
-- TRIGGER: auto-create user_xp row on new user
-- ============================================================
CREATE OR REPLACE FUNCTION fn_init_user_xp() RETURNS TRIGGER AS $$
BEGIN
    INSERT INTO user_xp (user_id) VALUES (NEW.id);
    INSERT INTO user_settings (user_id) VALUES (NEW.id);
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_init_user_xp
AFTER INSERT ON users
FOR EACH ROW EXECUTE FUNCTION fn_init_user_xp();

-- ============================================================
-- TRIGGER: auto-update updated_at on users
-- ============================================================
CREATE OR REPLACE FUNCTION fn_set_updated_at() RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = NOW();
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_users_updated_at
BEFORE UPDATE ON users
FOR EACH ROW EXECUTE FUNCTION fn_set_updated_at();

CREATE TRIGGER trg_ump_updated_at
BEFORE UPDATE ON user_module_progress
FOR EACH ROW EXECUTE FUNCTION fn_set_updated_at();

-- ============================================================
-- SAMPLE DATA: Demo student
-- password: 'demo1234' (bcrypt hash — replace with PHP-generated hash)
-- ============================================================
INSERT INTO users (full_name, email, password_hash, role, country, job_title) VALUES
    ('Carlos García',   'carlos@netcode.ac', '$2y$12$placeholder_hash_replace_me', 'student', 'CO', 'Network Engineer'),
    ('Ana Torres',      'ana@netcode.ac',    '$2y$12$placeholder_hash_replace_me', 'instructor', 'MX', 'IT Manager'),
    ('Admin Netcode',   'admin@netcode.ac',  '$2y$12$placeholder_hash_replace_me', 'admin', 'CO', NULL);

-- Enroll demo student in A1
INSERT INTO enrollments (user_id, level_id) VALUES (1, 1);

-- Seed some progress for demo student (first 3 modules of A1)
INSERT INTO user_module_progress (user_id, module_id, status, lessons_completed, quiz_passed, quiz_best_score, xp_earned, started_at, completed_at)
VALUES
    (1, 1, 'completed', 4, TRUE,  92, 350, NOW() - INTERVAL '10 days', NOW() - INTERVAL '8 days'),
    (1, 2, 'completed', 4, TRUE,  88, 350, NOW() - INTERVAL '8 days',  NOW() - INTERVAL '6 days'),
    (1, 3, 'in_progress', 2, FALSE, NULL, 100, NOW() - INTERVAL '2 days', NULL);
