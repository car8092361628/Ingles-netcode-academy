# NETCODE ACADEMY — LMS CONFIGURATION GUIDE
## Moodle, Canvas & Custom Platform Setup

---

## OVERVIEW

This guide covers how to deploy the Netcode Academy English Mastery Program on three platforms:
1. **Moodle** (open-source, recommended for institutions)
2. **Canvas** (commercial, recommended for corporate)
3. **Custom Web Platform** (for developers)

---

## PART 1: MOODLE CONFIGURATION

### 1.1 — Recommended Moodle Version

| Component | Recommendation |
|-----------|---------------|
| Moodle version | 4.3+ (LTS) |
| PHP | 8.1+ |
| Database | PostgreSQL 13+ or MySQL 8+ |
| Server | 4 CPU, 8GB RAM minimum (up to 500 students) |
| Storage | 100GB+ (audio/video content) |
| SSL | Required (HTTPS) |

### 1.2 — Course Structure in Moodle

**Top-level categories:**
```
Netcode Academy
├── A1 - Beginner
│   ├── M01 - Hello World
│   ├── M02 - Who Are You?
│   ├── ...
│   └── M10 - A1 Final Exam
├── A2 - Elementary
│   ├── M11 - Past and Present
│   ├── ...
│   └── M20 - A2 Final Exam
├── B1 - Intermediate
│   └── M21-M30 (same pattern)
├── B2 - Upper-Intermediate
├── C1 - Advanced
├── C2 - Proficiency
└── Specialized Tracks
    ├── Networking English
    ├── Cybersecurity English
    ├── Cloud Computing English
    ├── Corporate English
    ├── Interview Preparation
    └── Certification Prep (TOEFL/IELTS/Cambridge)
```

### 1.3 — Module Setup in Moodle

For each module (e.g., M01 Hello World), create the following activities:

| Activity Type | Moodle Tool | Content |
|--------------|-------------|---------|
| Introduction video | Video (embed) | 5-min teacher intro |
| Lesson content | Lesson activity | Grammar + vocabulary |
| Vocabulary flashcards | H5P Flashcards | 30-50 words per module |
| Listening practice | Audio + Assignment | Dialogue audio files |
| Grammar exercises | Quiz | Fill-in, multiple choice |
| Writing task | Assignment | Essay/email submission |
| Speaking task | Assignment (video) | Recorded speaking |
| Module quiz | Quiz | 25 questions, graded |
| Peer discussion | Forum | Optional community |
| AI lab log | Assignment | ChatGPT session log |

### 1.4 — Moodle Quiz Configuration

**For Module Quizzes (25 questions, 100 points):**

```
Quiz settings:
- Name: "Module X Quiz — [Module Title]"
- Description: Pass mark 70/100. Two attempts allowed.
- Open: [date module opens]
- Close: [optional — or leave open]
- Time limit: 60 minutes
- Attempts: 2 (first attempt for learning, second for grade)
- Grading method: Highest grade
- Shuffle questions: Yes
- Shuffle answers: Yes

Review options:
- After the attempt: Show right answers (on second attempt only)
- Show feedback: Yes (after both attempts)
```

**Question categories in Question Bank:**
```
Netcode Academy > A1 > Module 01 > Grammar
Netcode Academy > A1 > Module 01 > Vocabulary
Netcode Academy > A1 > Module 01 > Reading
Netcode Academy > B2 > Module 31 > Grammar
(etc.)
```

### 1.5 — Grading Setup in Moodle

**Grade categories per module:**

| Category | Weight |
|----------|--------|
| Lessons (completed) | 20% |
| Grammar exercises | 15% |
| Vocabulary exercises | 10% |
| Writing tasks | 25% |
| Speaking tasks | 15% |
| Module Quiz | 15% |
| **Total** | **100%** |

**Level grade calculation:**

| Item | Weight |
|------|--------|
| Module quizzes (avg of all 10) | 40% |
| Writing portfolio (best 3) | 20% |
| Speaking assessments (avg) | 20% |
| Final exam | 20% |
| **Total** | **100%** |

### 1.6 — Gamification in Moodle

**Recommended plugins:**

| Plugin | Purpose |
|--------|---------|
| Level Up! | XP and levels |
| Stash (Level Up add-on) | Badges and inventory |
| Completion Progress | Visual progress bar |
| Board | Leaderboard |
| H5P | Interactive content |
| Attendance | Track live sessions |

**XP configuration (Level Up! plugin):**

```
XP values:
- Complete a lesson: 50 XP
- Pass a quiz: 100 XP
- Pass quiz with 90%+: 150 XP
- Submit a writing task: 75 XP
- Add a forum post: 10 XP
- Receive a badge: bonus XP (variable)

Level thresholds: See gamification-system.md
```

### 1.7 — Completion Tracking

Enable completion tracking for each activity:

```
Module completion condition:
✅ All lessons: 100% complete
✅ Module quiz: Score 70%+
✅ Writing task: Submitted
✅ Speaking task: Submitted
→ MODULE COMPLETE → Award badge → Unlock next module
```

---

## PART 2: CANVAS CONFIGURATION

### 2.1 — Canvas Course Structure

**Course shells to create:**

| Course | Shell name |
|--------|-----------|
| A1 Beginner | `NETCODE-A1-2025` |
| A2 Elementary | `NETCODE-A2-2025` |
| B1 Intermediate | `NETCODE-B1-2025` |
| B2 Upper-Intermediate | `NETCODE-B2-2025` |
| C1 Advanced | `NETCODE-C1-2025` |
| C2 Proficiency | `NETCODE-C2-2025` |

**Enrollment model options:**
- **Self-enrollment**: Students buy and enroll directly (for public)
- **Manual enrollment**: Instructor adds students (for corporate)
- **SIS integration**: Auto-enroll via HR system (for enterprise)

### 2.2 — Canvas Module Pages Structure

For each module, create a Canvas Module with this structure:

```
[MODULE 01 — HELLO WORLD]
  📄 Module Overview (Page)
  🎥 Lesson 1.1 Video — Greetings (Media)
  📝 Lesson 1.1 Notes — Greetings (Page)
  ✅ Exercise 1.1 — Greetings Practice (Quiz)
  🎥 Lesson 1.2 Video — The Alphabet (Media)
  📝 Lesson 1.2 Notes — The Alphabet (Page)
  ✅ Exercise 1.2 — Spelling Practice (Quiz)
  🎥 Lesson 1.3 Video — Numbers (Media)
  📝 Lesson 1.3 Notes — Numbers (Page)
  ✅ Exercise 1.3 — Numbers Practice (Quiz)
  🎥 Lesson 1.4 Video — Verb To Be (Media)
  📝 Lesson 1.4 Notes — Verb To Be (Page)
  ✏️ Writing Task — Self-Introduction (Assignment)
  🎤 Speaking Task — Introduction Video (Media Recording)
  📊 Module 1 Quiz — 25 questions (Quiz)
  🏆 Module 1 Complete — Badge Issued
```

### 2.3 — Canvas Assignment Configuration

**Writing tasks:**

```
Assignment: M01 Writing — Professional Self-Introduction
Points: 100
Submission: Text entry or File Upload
Rubric: Use evaluation-rubrics.md email rubric (adapted)
Group: No
Peer review: Optional (B1+)
```

**Speaking tasks (video submission):**

```
Assignment: M01 Speaking — Record Your Introduction
Points: 100
Submission: Media Recording or File Upload
Instructions: Record a 60-second introduction using Module 1 vocabulary.
Rubric: Use evaluation-rubrics.md speaking rubric
Allowed types: Video (.mp4, .mov)
```

### 2.4 — Canvas Gradebook Setup

**Assignment groups:**

| Group | Weight |
|-------|--------|
| Lesson Completion | 10% |
| Exercises and Quizzes | 30% |
| Writing Assignments | 25% |
| Speaking Assignments | 20% |
| Final Exam | 15% |
| **Total** | **100%** |

### 2.5 — Canvas Announcements and Communication

**Recommended weekly announcements:**
- Monday: "New module unlocked! Here's what you'll learn this week."
- Wednesday: "Mid-week check-in: how are you doing?"
- Friday: "Weekly challenge reminder — don't forget the bonus XP!"
- End of module: "Congratulations on completing Module X!"

---

## PART 3: SCORM AND CONTENT PACKAGING

### 3.1 — SCORM Package Structure

If delivering content via SCORM (compatible with any LMS):

```
netcode-academy-a1.zip
├── imsmanifest.xml
├── content/
│   ├── module-01/
│   │   ├── lesson-1-1.html
│   │   ├── lesson-1-2.html
│   │   ├── lesson-1-3.html
│   │   ├── lesson-1-4.html
│   │   ├── quiz-module-1.html
│   │   └── media/
│   │       ├── dialogue-1-1.mp3
│   │       └── video-1-1.mp4
│   ├── module-02/
│   └── ...
└── shared/
    ├── css/
    │   └── netcode-academy.css
    ├── js/
    │   └── scorm-api.js
    └── images/
```

### 3.2 — SCORM Communication Settings

| Setting | Value |
|---------|-------|
| SCORM version | 2004 4th Edition (preferred) or 1.2 |
| Completion trigger | `cmi.completion_status = completed` |
| Success trigger | `cmi.success_status = passed` (70%+ score) |
| Score field | `cmi.score.scaled` (0.0 to 1.0) |
| Suspend data | Store per-lesson progress |

---

## PART 4: CUSTOM WEB PLATFORM (DEVELOPERS)

### 4.1 — Recommended Tech Stack

| Component | Technology |
|-----------|-----------|
| Frontend | React 18 + Next.js 14 |
| Backend API | Node.js + Express or FastAPI (Python) |
| Database | PostgreSQL + Redis (caching) |
| Authentication | Auth0 or Supabase Auth |
| File storage | AWS S3 or Cloudflare R2 |
| Video hosting | Mux or Cloudflare Stream |
| Search | Algolia or Elasticsearch |
| Payments | Stripe |
| Email | SendGrid or Resend |

### 4.2 — Database Schema (Core Tables)

```sql
-- Users
users (
  id UUID PRIMARY KEY,
  email VARCHAR UNIQUE,
  name VARCHAR,
  native_language VARCHAR DEFAULT 'es',
  created_at TIMESTAMP,
  updated_at TIMESTAMP
)

-- Student Levels and Progress
student_progress (
  id UUID PRIMARY KEY,
  user_id UUID REFERENCES users(id),
  level VARCHAR(2), -- A1, A2, B1, B2, C1, C2
  module_number INT,
  lesson_number INT,
  status VARCHAR, -- not_started, in_progress, completed
  score DECIMAL(5,2),
  completed_at TIMESTAMP
)

-- XP and Gamification
student_xp (
  id UUID PRIMARY KEY,
  user_id UUID REFERENCES users(id),
  xp_total INT DEFAULT 0,
  rank_level INT DEFAULT 1,
  streak_days INT DEFAULT 0,
  last_activity_date DATE,
  updated_at TIMESTAMP
)

-- Badges
badges (
  id UUID PRIMARY KEY,
  name VARCHAR,
  description TEXT,
  image_url VARCHAR,
  xp_reward INT,
  criteria JSONB
)

student_badges (
  user_id UUID REFERENCES users(id),
  badge_id UUID REFERENCES badges(id),
  earned_at TIMESTAMP,
  PRIMARY KEY (user_id, badge_id)
)

-- Quiz Attempts
quiz_attempts (
  id UUID PRIMARY KEY,
  user_id UUID REFERENCES users(id),
  module_id VARCHAR,
  attempt_number INT,
  score DECIMAL(5,2),
  answers JSONB,
  started_at TIMESTAMP,
  completed_at TIMESTAMP
)

-- Writing and Speaking Submissions
submissions (
  id UUID PRIMARY KEY,
  user_id UUID REFERENCES users(id),
  assignment_id VARCHAR,
  content TEXT,
  file_url VARCHAR,
  status VARCHAR, -- submitted, grading, graded
  score DECIMAL(5,2),
  feedback TEXT,
  submitted_at TIMESTAMP,
  graded_at TIMESTAMP,
  graded_by UUID REFERENCES users(id)
)
```

### 4.3 — API Endpoints (Core)

```
Authentication:
POST /api/auth/register
POST /api/auth/login
POST /api/auth/refresh

Progress:
GET  /api/progress/{userId}
POST /api/progress/complete-lesson
POST /api/progress/complete-module
GET  /api/progress/streak/{userId}

Content:
GET  /api/levels
GET  /api/levels/{level}/modules
GET  /api/modules/{moduleId}/lessons
GET  /api/lessons/{lessonId}

Assessments:
GET  /api/quizzes/{moduleId}
POST /api/quizzes/{moduleId}/submit
GET  /api/quiz-attempts/{userId}

Submissions:
POST /api/submissions/writing
POST /api/submissions/speaking
GET  /api/submissions/{userId}
PUT  /api/submissions/{id}/grade (instructor only)

Gamification:
GET  /api/xp/{userId}
POST /api/xp/add
GET  /api/badges/{userId}
GET  /api/leaderboard/{type}

AI Labs:
POST /api/ai-labs/log
GET  /api/ai-labs/{userId}
```

### 4.4 — Access Control (Enrollment)

| Role | Access |
|------|--------|
| Student | Their current level + all completed levels |
| Premium Student | All levels simultaneously |
| Instructor | All student data for their cohort |
| Admin | Full platform access |
| Corporate Manager | Dashboard for their company's students |

---

## PART 5: ACCESSIBILITY AND COMPLIANCE

### 5.1 — Accessibility Requirements

| Requirement | Standard |
|------------|---------|
| Screen reader | WCAG 2.1 AA |
| Keyboard navigation | All features navigable by keyboard |
| Alt text | All images have descriptive alt text |
| Captions | All audio/video content has captions |
| Color contrast | Minimum 4.5:1 ratio |
| Font size | Minimum 16px body text |
| Language | `<html lang="es">` for Spanish interface |

### 5.2 — Data Privacy (GDPR/Latin American regulations)

| Requirement | Action |
|-------------|--------|
| Data minimization | Collect only necessary personal data |
| Consent | Explicit opt-in for marketing emails |
| Right to erasure | Data deletion available within 30 days |
| Data export | Student can export their progress data |
| Password storage | bcrypt with salt rounds 12+ |
| Session tokens | HTTPOnly cookies, 24-hour expiry |
| Audit logs | Store for 1 year minimum |

---

## PART 6: INSTRUCTOR DASHBOARD FEATURES

### Required Instructor Tools

| Feature | Description |
|---------|-------------|
| Student roster | See all enrolled students + progress |
| Progress overview | % completion per student per module |
| Assessment queue | Pending writing/speaking tasks to grade |
| Grade book | Enter grades, add feedback |
| Attendance | Mark attendance for live sessions |
| Message center | Send messages to students or groups |
| Reports | Export progress reports (CSV, PDF) |
| AI flag | See which students haven't done AI labs |
| Alert system | Auto-flag students falling behind |

---

## PART 7: QUICK SETUP CHECKLIST

### Moodle Quick Start

```
□ Install Moodle 4.3+
□ Install recommended plugins (Level Up!, H5P, Board)
□ Create course categories (A1-C2 + Specialized)
□ Create first course: A1 Beginner
□ Import module content from .md files (convert to Moodle pages)
□ Set up Question Bank (import from question-bank files)
□ Configure XP values in Level Up! plugin
□ Create badge images and configure awards
□ Create enrollment key for cohort
□ Test with 3 pilot students before launch

Estimated setup time: 40-60 hours for full A1 level
```

### Canvas Quick Start

```
□ Create Canvas account / institution
□ Create course shells (one per level)
□ Set up assignment groups with weights
□ Import content as Canvas Pages
□ Create quizzes (import from question bank)
□ Set up rubrics (import from evaluation-rubrics.md)
□ Configure badges (Canvas Badges / Badgr integration)
□ Add enrollment settings
□ Test with pilot group

Estimated setup time: 30-50 hours for full A1 level
```
